<?php
/**
 * FULL tour-catalog sync — intended to run nightly via cron.
 *
 *   php process/syncTours.php
 *
 * 1. Acquires lock.
 * 2. Calls /activity.json/active-ids — all sellable activity ids.
 * 3. For each id, calls /activity.json/{id} for full ActivityDto (title, description,
 *    photos, rates, pricing categories, vendor, location, cancellation policy, ...).
 * 4. Writes one row per unique tour into data/tours.csv (atomic).
 * 5. Updates data/last_sync.json with last_full_sync timestamp.
 *
 * Dates / times / availability are deliberately NOT stored — fetch those live
 * on the product page via /activity.json/{id}/availabilities or
 * /activity.json/{id}/upcoming-availabilities/{max}.
 *
 * Exit codes:
 *   0 — success
 *   1 — fatal (logged)
 *   2 — another sync already in progress (lock held)
 */

declare(strict_types=1);

require __DIR__ . '/lib.php';
$cfg = require __DIR__ . '/config.php';

$started = microtime(true);
$lock = lock_acquire($cfg);
if (!$lock) {
    fwrite(STDERR, "Another sync process holds the lock; exiting.\n");
    exit(2);
}

try {
    logmsg($cfg, 'info', "FULL tour sync starting (host={$cfg['host']}, lang={$cfg['lang']}, currency={$cfg['currency']})");

    // ----- 1) Active activity IDs -----------------------------------------
    $resp = bokun_request($cfg, 'GET', '/activity.json/active-ids');
    $suppliers = $resp['body']['suppliers'] ?? [];
    $allIds = [];
    foreach ($suppliers as $s) {
        foreach (($s['activityIds'] ?? []) as $aid) {
            $allIds[] = (int) $aid;
        }
    }
    $allIds = array_values(array_unique($allIds));
    logmsg($cfg, 'info', 'active activities: ' . count($allIds) . ' across ' . count($suppliers) . ' suppliers');

    // ----- 2) Fetch full detail per activity ------------------------------
    @mkdir(dirname($cfg['csv_path']), 0775, true);
    $tmpCsv = $cfg['csv_path'] . '.tmp';
    $fh = csv_open($tmpCsv, 'w');

    $written = 0;
    $skipped = [];
    $fetched_at = gmdate('c');

    foreach ($allIds as $i => $aid) {
        $url = "/activity.json/$aid"
            . '?lang=' . rawurlencode($cfg['lang'])
            . '&currency=' . rawurlencode($cfg['currency']);
        try {
            $r = bokun_request($cfg, 'GET', $url);
        } catch (Throwable $e) {
            logmsg($cfg, 'warn', "activity $aid detail failed: " . $e->getMessage());
            $skipped[] = $aid;
            usleep((int) $cfg['request_delay_us']);
            continue;
        }
        $body = $r['body'];
        if (!is_array($body) || empty($body['id'])) {
            logmsg($cfg, 'warn', "activity $aid returned empty/invalid body");
            $skipped[] = $aid;
            usleep((int) $cfg['request_delay_us']);
            continue;
        }
        csv_write_row($fh, flatten_activity($body, $fetched_at));
        $written++;

        if (($i + 1) % 10 === 0 || $i === count($allIds) - 1) {
            logmsg($cfg, 'info', sprintf('progress %d/%d activities; %d rows written',
                $i + 1, count($allIds), $written));
        }
        usleep((int) $cfg['request_delay_us']);
    }

    fclose($fh);
    rename($tmpCsv, $cfg['csv_path']);

    // ----- 3) Save state --------------------------------------------------
    $state = state_load($cfg['state_path']);
    $state['last_full_sync']            = gmdate('c');
    $state['last_full_sync_rows']       = $written;
    $state['last_full_sync_activities'] = count($allIds);
    $state['last_full_sync_skipped']    = $skipped;
    // After a full sync, the resync watermark is "now" — no need to redo recent updates.
    $state['last_resync'] = gmdate('c');
    state_save($cfg['state_path'], $state);

    $elapsed = round(microtime(true) - $started, 1);
    logmsg($cfg, 'info', "FULL tour sync done in {$elapsed}s — $written rows, "
        . count($allIds) . ' activities (' . count($skipped) . ' skipped)');
    echo "OK $written tours in {$elapsed}s -> {$cfg['csv_path']}\n";
    exit(0);

} catch (Throwable $e) {
    logmsg($cfg, 'error', 'FATAL: ' . $e->getMessage());
    fwrite(STDERR, 'FATAL: ' . $e->getMessage() . "\n");
    exit(1);
} finally {
    lock_release($lock);
}

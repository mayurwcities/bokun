<?php
/**
 * INCREMENTAL tour-catalog resync — intended to run every 5-15 minutes via cron.
 *
 *   php process/resyncTours.php
 *
 * Strategy:
 *   1. Read state.last_resync.
 *   2. Call /activity.json/list-updated?fromDate=<last_resync>&toDate=<now>.
 *   3. For each modified activity id, refetch full /activity.json/{id} detail.
 *   4. Replace that activity's row in tours.csv (atomic rewrite).
 *      Also reconcile against /activity.json/active-ids to delete rows for
 *      activities that have been deactivated.
 *   5. Update state.last_resync.
 *
 * Exit codes:
 *   0 — success
 *   1 — fatal
 *   2 — lock held
 *   3 — no full sync has run yet; run syncTours.php first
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
    $state = state_load($cfg['state_path']);
    if (empty($state['last_full_sync']) || !is_file($cfg['csv_path'])) {
        fwrite(STDERR, "No prior full sync (run syncTours.php first)\n");
        exit(3);
    }

    $fromTs   = $state['last_resync'] ?? $state['last_full_sync'];
    $fromDate = gmdate('Y-m-d\TH:i:s.000', strtotime($fromTs));
    $toDate   = gmdate('Y-m-d\TH:i:s.000');
    logmsg($cfg, 'info', "RESYNC starting (from=$fromDate to=$toDate)");

    // ----- 1) Find activities changed since watermark ----------------------
    $url = '/activity.json/list-updated'
        . '?fromDate=' . rawurlencode($fromDate)
        . '&toDate='   . rawurlencode($toDate);
    $r = bokun_request($cfg, 'GET', $url);
    $body = $r['body'];

    // Response shape: { updatedProducts: [{productId, updateTimestamp}, ...] }.
    // Tolerate alternative shapes seen in other deployments.
    $items = [];
    if (is_array($body)) {
        if (isset($body['updatedProducts']) && is_array($body['updatedProducts'])) {
            $items = $body['updatedProducts'];
        } elseif (isset($body['items']) && is_array($body['items'])) {
            $items = $body['items'];
        } elseif (isset($body[0]) && is_array($body[0])) {
            $items = $body;
        }
    }
    $modifiedIds = [];
    foreach ($items as $it) {
        if (is_array($it)) {
            if (!empty($it['productId']))  { $modifiedIds[] = (int) $it['productId']; }
            elseif (!empty($it['id']))     { $modifiedIds[] = (int) $it['id']; }
        } elseif (is_numeric($it)) {
            $modifiedIds[] = (int) $it;
        }
    }
    $modifiedIds = array_values(array_unique($modifiedIds));

    // ----- 2) Reconcile against active-ids (delete deactivated tours) -----
    $activeResp = bokun_request($cfg, 'GET', '/activity.json/active-ids');
    $activeIds = [];
    foreach (($activeResp['body']['suppliers'] ?? []) as $s) {
        foreach (($s['activityIds'] ?? []) as $aid) { $activeIds[(int) $aid] = true; }
    }

    $byActivity = csv_read_all($cfg['csv_path']);
    $beforeCount = count($byActivity);
    $removed = [];
    foreach ($byActivity as $aid => $_) {
        if (!isset($activeIds[(int) $aid])) {
            unset($byActivity[$aid]);
            $removed[] = (int) $aid;
        }
    }
    logmsg($cfg, 'info', 'modified=' . count($modifiedIds)
        . ' deactivated=' . count($removed)
        . (count($modifiedIds) ? ' [' . implode(',', array_slice($modifiedIds, 0, 20))
            . (count($modifiedIds) > 20 ? ',...' : '') . ']' : ''));

    // ----- 3) For each modified id, refetch detail and replace its row ----
    $refreshed = 0;
    $skipped   = [];
    $fetchedAt = gmdate('c');
    foreach ($modifiedIds as $aid) {
        if (!isset($activeIds[$aid])) {
            // Deactivated before we could refresh — already removed above.
            continue;
        }
        $u = "/activity.json/$aid"
            . '?lang=' . rawurlencode($cfg['lang'])
            . '&currency=' . rawurlencode($cfg['currency']);
        try {
            $rr = bokun_request($cfg, 'GET', $u);
        } catch (Throwable $e) {
            logmsg($cfg, 'warn', "activity $aid detail failed: " . $e->getMessage());
            $skipped[] = $aid;
            usleep((int) $cfg['request_delay_us']);
            continue;
        }
        $body = $rr['body'];
        if (!is_array($body) || empty($body['id'])) {
            $skipped[] = $aid;
            usleep((int) $cfg['request_delay_us']);
            continue;
        }
        $byActivity[(string) $aid] = flatten_activity($body, $fetchedAt);
        $refreshed++;
        usleep((int) $cfg['request_delay_us']);
    }

    // ----- 4) Rewrite CSV atomically --------------------------------------
    $afterCount = csv_rewrite($cfg['csv_path'], $byActivity);

    // ----- 5) Save state --------------------------------------------------
    $state['last_resync']                  = gmdate('c');
    $state['last_resync_modified_count']   = count($modifiedIds);
    $state['last_resync_refreshed']        = $refreshed;
    $state['last_resync_deactivated']      = $removed;
    $state['last_resync_skipped']          = $skipped;
    state_save($cfg['state_path'], $state);

    $elapsed = round(microtime(true) - $started, 1);
    logmsg($cfg, 'info', sprintf(
        'RESYNC done in %ss — refreshed %d, deactivated %d, skipped %d, rows %d->%d',
        $elapsed, $refreshed, count($removed), count($skipped), $beforeCount, $afterCount
    ));
    echo "OK refreshed=$refreshed deactivated=" . count($removed)
        . " rows=$afterCount ({$elapsed}s)\n";
    exit(0);

} catch (Throwable $e) {
    logmsg($cfg, 'error', 'FATAL: ' . $e->getMessage());
    fwrite(STDERR, 'FATAL: ' . $e->getMessage() . "\n");
    exit(1);
} finally {
    lock_release($lock);
}

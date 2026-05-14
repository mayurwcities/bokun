<?php
/**
 * Probes every active tour to see whether `POST /shopping-cart.json/.../activity`
 * actually succeeds with sensible default parameters (1 adult, first open slot,
 * default rate). Writes `data/bookability.json` so the Next.js storefront can
 * filter out tours that Bokun rejects.
 *
 * Run after each full tour sync:
 *
 *   php process/syncTours.php && php process/probeBookability.php
 */

declare(strict_types=1);

require __DIR__ . '/lib.php';
$cfg = require __DIR__ . '/config.php';
$outPath = __DIR__ . '/data/bookability.json';

$lock = lock_acquire($cfg);
if (!$lock) { fwrite(STDERR, "Another sync holds the lock; exiting.\n"); exit(2); }

try {
    logmsg($cfg, 'info', 'BOOKABILITY probe starting');
    $resp = bokun_request($cfg, 'GET', '/activity.json/active-ids');
    $allIds = [];
    foreach (($resp['body']['suppliers'] ?? []) as $s) {
        foreach (($s['activityIds'] ?? []) as $aid) { $allIds[] = (int) $aid; }
    }
    $allIds = array_values(array_unique($allIds));
    logmsg($cfg, 'info', 'probing ' . count($allIds) . ' activities');

    $tours = [];
    $bookableCount = 0;
    $sessionId = 'wc-bookability-' . bin2hex(random_bytes(6));

    foreach ($allIds as $i => $aid) {
        $entry = ['bookable' => false, 'reason' => null, 'detail' => null];

        // 1) Resolve adult pricing category
        try {
            $d = bokun_request($cfg, 'GET', '/activity.json/' . $aid
                . '?lang=' . rawurlencode($cfg['lang']) . '&currency=' . rawurlencode($cfg['currency']));
        } catch (Throwable $e) {
            $entry['reason'] = 'DETAIL_FAILED';
            $entry['detail'] = substr($e->getMessage(), 0, 200);
            $tours[(string) $aid] = $entry;
            usleep((int) $cfg['request_delay_us']);
            continue;
        }
        $body = $d['body'];
        $adultPc = null;
        foreach (($body['pricingCategories'] ?? []) as $pc) {
            if (($pc['ticketCategory'] ?? '') === 'ADULT') { $adultPc = (int) $pc['id']; break; }
        }
        if (!$adultPc) {
            $entry['reason'] = 'NO_ADULT_CATEGORY';
            $entry['detail'] = 'This tour has no ADULT pricing category configured.';
            $tours[(string) $aid] = $entry;
            usleep((int) $cfg['request_delay_us']);
            continue;
        }

        // 2) First open slot
        try {
            $av = bokun_request($cfg, 'GET', '/activity.json/' . $aid
                . '/upcoming-availabilities/5?lang=' . rawurlencode($cfg['lang']));
        } catch (Throwable $e) {
            $entry['reason'] = 'AVAILABILITY_FAILED';
            $entry['detail'] = substr($e->getMessage(), 0, 200);
            $tours[(string) $aid] = $entry;
            usleep((int) $cfg['request_delay_us']);
            continue;
        }
        $list = is_array($av['body']) && array_keys($av['body']) === range(0, count($av['body']) - 1) ? $av['body'] : [$av['body']];
        $slot = null;
        foreach ($list as $a) {
            if (!is_array($a) || !empty($a['soldOut'])) continue;
            if (empty($a['defaultRateId']) && empty($a['rates'][0]['id'])) continue;
            $slot = $a; break;
        }
        if (!$slot) {
            $entry['reason'] = 'NO_AVAILABILITY';
            $entry['detail'] = 'No upcoming open slots.';
            $tours[(string) $aid] = $entry;
            usleep((int) $cfg['request_delay_us']);
            continue;
        }

        $startTimeId = (int) $slot['startTimeId'];
        $rateId      = (int) ($slot['defaultRateId'] ?: $slot['rates'][0]['id']);
        $ymd = substr($slot['id'], -8);
        $date = substr($ymd, 0, 4) . '-' . substr($ymd, 4, 2) . '-' . substr($ymd, 6, 2);

        // 3) Try cart add (1 adult)
        try {
            $r = bokun_request($cfg, 'POST',
                '/shopping-cart.json/session/' . rawurlencode($sessionId) . '/activity'
                    . '?lang=' . rawurlencode($cfg['lang']) . '&currency=' . rawurlencode($cfg['currency']),
                [
                    'activityId'  => $aid,
                    'startTimeId' => $startTimeId,
                    'date'        => $date,
                    'rateId'      => $rateId,
                    'pickup'      => false,
                    'dropoff'     => false,
                    'extras'      => [],
                    'pricingCategoryBookings' => [
                        ['pricingCategoryId' => $adultPc, 'extras' => []],
                    ],
                ]);
            // Success — pull the price and clean the cart.
            $cart = $r['body'];
            $abs = $cart['activityBookings'] ?? [];
            if (!empty($abs)) {
                $entry['bookable']   = true;
                $entry['samplePrice'] = $abs[0]['totalPrice'] ?? null;
                $entry['currency']    = $cart['singleAllowedCurrency'] ?? $cfg['currency'];
                $abId = (int) $abs[0]['id'];
                try {
                    bokun_request($cfg, 'GET',
                        '/shopping-cart.json/session/' . rawurlencode($sessionId)
                        . '/remove-activity/' . $abId
                        . '?lang=' . rawurlencode($cfg['lang']) . '&currency=' . rawurlencode($cfg['currency']));
                } catch (Throwable $e) {
                    logmsg($cfg, 'debug', "cleanup removal failed for $aid: " . $e->getMessage());
                }
                $bookableCount++;
            } else {
                $entry['reason'] = 'EMPTY_CART';
                $entry['detail'] = 'Add returned no activity bookings.';
            }
        } catch (Throwable $e) {
            // Parse the JSON reason out of the error string if possible.
            $msg = $e->getMessage();
            $reason = null;
            if (preg_match('/"reason":"([A-Z_]+)"/', $msg, $m)) {
                $reason = $m[1];
            } elseif (strpos($msg, 'Invalid') !== false) {
                $reason = 'INVALID_DATA';
            } else {
                $reason = 'CART_ADD_FAILED';
            }
            $entry['reason'] = $reason;
            $entry['detail'] = substr($msg, 0, 200);
        }

        $tours[(string) $aid] = $entry;
        if (($i + 1) % 10 === 0 || $i === count($allIds) - 1) {
            logmsg($cfg, 'info', sprintf('progress %d/%d — %d bookable so far',
                $i + 1, count($allIds), $bookableCount));
        }
        usleep((int) $cfg['request_delay_us']);
    }

    $payload = [
        'probedAt'       => gmdate('c'),
        'host'           => $cfg['host'],
        'totalProbed'    => count($tours),
        'bookableCount'  => $bookableCount,
        'tours'          => $tours,
    ];
    @mkdir(dirname($outPath), 0775, true);
    file_put_contents($outPath, json_encode($payload, JSON_PRETTY_PRINT));
    logmsg($cfg, 'info', "BOOKABILITY done — $bookableCount / " . count($tours) . " bookable -> $outPath");
    echo "OK $bookableCount / " . count($tours) . " bookable -> $outPath\n";
    exit(0);

} catch (Throwable $e) {
    logmsg($cfg, 'error', 'FATAL: ' . $e->getMessage());
    fwrite(STDERR, 'FATAL: ' . $e->getMessage() . "\n");
    exit(1);
} finally {
    lock_release($lock);
}

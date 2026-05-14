<?php
/**
 * Live probe of Bokun production API.
 * Reads credentials from env so they stay out of source.
 *
 *   BOKUN_ACCESS_KEY=... BOKUN_SECRET_KEY=... php probe.php
 */

declare(strict_types=1);

require __DIR__ . '/BokunClient.php';

$accessKey = getenv('BOKUN_ACCESS_KEY') ?: '';
$secretKey = getenv('BOKUN_SECRET_KEY') ?: '';
$host      = getenv('BOKUN_HOST') ?: BokunClient::HOST_PROD;

if ($accessKey === '' || $secretKey === '') {
    fwrite(STDERR, "Set BOKUN_ACCESS_KEY and BOKUN_SECRET_KEY env vars\n");
    exit(1);
}

$bokun = new BokunClient($accessKey, $secretKey, $host);

echo "==> host: $host\n";

// 1. List all sellable activity IDs grouped by supplier.
echo "\n--- GET /activity.json/active-ids ---\n";
$ids = $bokun->activeActivityIds();
echo substr(json_encode($ids['body'], JSON_PRETTY_PRINT), 0, 2000) . "\n";

// 2. Search activities (first page, 5 results).
echo "\n--- POST /activity.json/search ---\n";
$search = $bokun->activitySearch(['page' => 1, 'pageSize' => 5], ['lang' => 'EN', 'currency' => 'USD']);
$body   = $search['body'];
echo "totalHits: " . ($body['totalHits'] ?? '?') . "\n";
foreach (($body['items'] ?? []) as $item) {
    $keyPhoto = $item['keyPhoto']['originalUrl'] ?? '(no photo)';
    echo "  - [{$item['id']}] {$item['title']}\n      photo: $keyPhoto\n";
}

// 3. Pick the first activity and pull details + availability.
$firstId = null;
foreach ($ids['body']['suppliers'] ?? [] as $s) {
    if (!empty($s['activityIds'])) {
        $firstId = (int) $s['activityIds'][0];
        break;
    }
}
if ($firstId === null) {
    echo "\nNo activities available on this account.\n";
    exit(0);
}

echo "\n--- GET /activity.json/$firstId ---\n";
$detail = $bokun->getActivity($firstId, ['lang' => 'EN', 'currency' => 'USD']);
$a = $detail['body'];

echo "Title:       " . ($a['title'] ?? '') . "\n";
echo "Slug:        " . ($a['slug'] ?? '') . "\n";
echo "BookingType: " . ($a['bookingType'] ?? '') . "\n";
echo "Duration:    " . ($a['durationText'] ?? '') . "\n";
echo "Photos:      " . count($a['photos'] ?? []) . " (key photo: " . ($a['keyPhoto']['originalUrl'] ?? '-') . ")\n";
echo "Derived photo sizes: ";
foreach (($a['keyPhoto']['derived'] ?? []) as $d) {
    echo "{$d['name']} ";
}
echo "\nPricing categories:\n";
foreach (($a['pricingCategories'] ?? []) as $pc) {
    echo "  - id={$pc['id']} \"{$pc['title']}\" ({$pc['ticketCategory']}, age {$pc['minAge']}-{$pc['maxAge']})\n";
}

echo "\n--- GET /activity.json/$firstId/upcoming-availabilities/3 ---\n";
$avail = $bokun->upcomingAvailabilities($firstId, 3);
$list  = is_array($avail['body']) && isset($avail['body'][0]) ? $avail['body'] : [$avail['body']];
foreach (array_slice($list, 0, 3) as $av) {
    if (!is_array($av)) continue;
    $rateIds = array_map(function ($r) { return $r['id']; }, $av['rates'] ?? []);
    echo "  - id={$av['id']} startTimeId={$av['startTimeId']} {$av['localizedDate']} {$av['startTime']} "
        . "seats={$av['availabilityCount']} soldOut=" . ($av['soldOut'] ? 'y' : 'n')
        . " rates=[" . implode(',', $rateIds) . "]\n";
}

echo "\nDone.\n";

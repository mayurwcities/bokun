<?php
/**
 * Hit every Bokun REST v1 endpoint we can call safely and write a per-endpoint file
 * into apiCalls/. Each file records: method, full path, query params, request body,
 * response status, and response body (with truncation marker if oversized).
 *
 * Destructive endpoints (create-booking, cancel, edit, etc.) are recorded as STUBS
 * — they document the shape but do not actually fire against production.
 *
 *   BOKUN_ACCESS_KEY=... BOKUN_SECRET_KEY=... php runAllApis.php
 */

declare(strict_types=1);

require __DIR__ . '/BokunClient.php';

$outDir = __DIR__ . '/apiCalls';
@mkdir($outDir, 0775, true);

$client = new BokunClient(getenv('BOKUN_ACCESS_KEY'), getenv('BOKUN_SECRET_KEY'));
$counter = 0;
$index   = [];
$startedAt = microtime(true);

/** Cap a JSON body so individual files stay readable. */
function trimBody($body, int $maxBytes = 60000): string
{
    $json = is_string($body) ? $body : json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    $len  = strlen($json);
    if ($len > $maxBytes) {
        return substr($json, 0, $maxBytes) . "\n\n... [TRUNCATED — original $len bytes]";
    }
    return $json;
}

function writeFile(int $n, string $slug, string $title, array $meta, $reqBody, $resp, ?string $error = null, ?string $note = null): string
{
    global $outDir, $index;
    $name = sprintf('%02d-%s.md', $n, $slug);
    $path = "$outDir/$name";

    $lines   = [];
    $lines[] = "# $n. $title";
    $lines[] = '';
    $lines[] = "**Method:** `{$meta['method']}`";
    $lines[] = "**Path:** `{$meta['path']}`";
    if (!empty($meta['summary'])) {
        $lines[] = "**Summary:** {$meta['summary']}";
    }
    if (!empty($meta['params'])) {
        $lines[] = "**Path / query params:**";
        $lines[] = '';
        $lines[] = '```json';
        $lines[] = json_encode($meta['params'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        $lines[] = '```';
    }
    if ($reqBody !== null) {
        $lines[] = "**Request body:**";
        $lines[] = '';
        $lines[] = '```json';
        $lines[] = is_string($reqBody) ? $reqBody : json_encode($reqBody, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        $lines[] = '```';
    }
    if (!empty($note)) {
        $lines[] = '';
        $lines[] = "> $note";
    }
    $lines[] = '';
    if ($error !== null) {
        $lines[] = '**Status:** ERROR';
        $lines[] = '';
        $lines[] = '```text';
        $lines[] = $error;
        $lines[] = '```';
        $statusLabel = 'ERR';
    } elseif ($resp === null) {
        $lines[] = '**Status:** STUB (not invoked — destructive endpoint).';
        $statusLabel = 'STUB';
    } else {
        $status = $resp['status'] ?? '?';
        $lines[] = "**Response status:** `$status`";
        $lines[] = '';
        $lines[] = '**Response body:**';
        $lines[] = '';
        $lines[] = '```json';
        $lines[] = trimBody($resp['body']);
        $lines[] = '```';
        $statusLabel = (string) $status;
    }

    file_put_contents($path, implode("\n", $lines) . "\n");
    $index[] = [
        'n'      => $n,
        'file'   => $name,
        'method' => $meta['method'],
        'path'   => $meta['path'],
        'status' => $statusLabel,
        'note'   => $error ?? $note ?? '',
    ];
    return $path;
}

/** Call live, swallow errors so the run continues. Returns [resp, errMsg]. */
function call(BokunClient $c, string $method, string $path, $body = null): array
{
    try {
        $r = $c->request($method, $path, $body);
        return [$r, null];
    } catch (Throwable $e) {
        $msg = $e->getMessage();
        return [null, $msg];
    }
}

function next_(): int { static $i = 0; return ++$i; }

// =====================================================================
// 1) Reference data
// =====================================================================
echo "[1] reference data...\n";

[$r, $e] = call($client, 'GET', '/currency.json/findAll');
writeFile(next_(), 'currency-findAll', 'Currencies (findAll)',
    ['method' => 'GET', 'path' => '/currency.json/findAll', 'summary' => 'List supported currencies for the channel.'],
    null, $r, $e);

[$r, $e] = call($client, 'GET', '/country.json/findAll');
writeFile(next_(), 'country-findAll', 'Countries (findAll)',
    ['method' => 'GET', 'path' => '/country.json/findAll', 'summary' => 'List supported countries / nationalities.'],
    null, $r, $e);

[$r, $e] = call($client, 'GET', '/language.json/findAll');
writeFile(next_(), 'language-findAll', 'Languages (findAll)',
    ['method' => 'GET', 'path' => '/language.json/findAll', 'summary' => 'List supported translation languages.'],
    null, $r, $e);

[$r, $e] = call($client, 'GET', '/tag.json/groups');
writeFile(next_(), 'tag-groups', 'Tag groups',
    ['method' => 'GET', 'path' => '/tag.json/groups', 'summary' => 'List all tag groups available across products.'],
    null, $r, $e);

foreach (['ACTIVITIES', 'ACCOMMODATION', 'TRANSPORT', 'CAR_RENTAL'] as $pt) {
    [$r, $e] = call($client, 'GET', "/category.json/$pt");
    writeFile(next_(), 'category-' . strtolower($pt), "Categories for product type $pt",
        ['method' => 'GET', 'path' => "/category.json/$pt", 'summary' => 'List categories for a product type.'],
        null, $r, $e);
}

[$r, $e] = call($client, 'GET', '/product-list.json/list');
writeFile(next_(), 'product-list-list', 'Product lists',
    ['method' => 'GET', 'path' => '/product-list.json/list', 'summary' => 'Curated product lists configured on the channel.'],
    null, $r, $e);

// If product lists exist, fetch the first by id and slug
$plList = $r['body'] ?? [];
$firstList = is_array($plList) && isset($plList[0]) ? $plList[0] : null;
if ($firstList && !empty($firstList['id'])) {
    [$r, $e] = call($client, 'GET', '/product-list.json/' . $firstList['id']);
    writeFile(next_(), 'product-list-by-id', 'Product list by id',
        ['method' => 'GET', 'path' => '/product-list.json/{id}', 'summary' => 'Get one product list by id.',
         'params' => ['id' => $firstList['id']]],
        null, $r, $e);
}
if ($firstList && !empty($firstList['slug'])) {
    [$r, $e] = call($client, 'GET', '/product-list.json/slug/' . rawurlencode($firstList['slug']));
    writeFile(next_(), 'product-list-by-slug', 'Product list by slug',
        ['method' => 'GET', 'path' => '/product-list.json/slug/{slug}', 'summary' => 'Get one product list by slug.',
         'params' => ['slug' => $firstList['slug']]],
        null, $r, $e);
} else {
    writeFile(next_(), 'product-list-by-slug', 'Product list by slug',
        ['method' => 'GET', 'path' => '/product-list.json/slug/{slug}', 'summary' => 'Get one product list by slug.'],
        null, null, null, 'No product lists with a slug configured on this account — endpoint not invoked.');
}

// =====================================================================
// 2) Activities — discovery / detail / availability / pricing
// =====================================================================
echo "[2] activities...\n";

[$activeIds, $e] = call($client, 'GET', '/activity.json/active-ids');
writeFile(next_(), 'activity-active-ids', 'Active activity IDs',
    ['method' => 'GET', 'path' => '/activity.json/active-ids', 'summary' => 'All sellable activity IDs grouped by supplier.'],
    null, $activeIds, $e);

$firstActivityId = null;
$allIds = [];
foreach (($activeIds['body']['suppliers'] ?? []) as $s) {
    foreach ($s['activityIds'] ?? [] as $aid) {
        $allIds[] = (int) $aid;
        if ($firstActivityId === null) { $firstActivityId = (int) $aid; }
    }
}
$sampleIds = array_slice($allIds, 0, 5);

[$r, $e] = call($client, 'GET', '/activity.json/list-by-id?ids=' . implode(',', $sampleIds) . '&lang=EN&currency=USD');
writeFile(next_(), 'activity-list-by-id', 'Activity list by IDs',
    ['method' => 'GET', 'path' => '/activity.json/list-by-id',
     'summary' => 'Bulk fetch activities by ID.',
     'params' => ['ids' => implode(',', $sampleIds), 'lang' => 'EN', 'currency' => 'USD']],
    null, $r, $e);

$fromDate = gmdate('Y-m-d\TH:i:s.000', strtotime('-30 days'));
$toDate   = gmdate('Y-m-d\TH:i:s.000');
[$r, $e] = call($client, 'GET', '/activity.json/list-updated?fromDate=' . rawurlencode($fromDate) . '&toDate=' . rawurlencode($toDate));
writeFile(next_(), 'activity-list-updated', 'Activities updated in date range',
    ['method' => 'GET', 'path' => '/activity.json/list-updated',
     'summary' => 'IDs + lastModified timestamps for activities changed in interval.',
     'params' => ['fromDate' => $fromDate, 'toDate' => $toDate]],
    null, $r, $e);

$searchBody = [
    'page' => 1, 'pageSize' => 5,
    'sortField' => 'POPULARITY', 'sortOrder' => 'DESC',
];
[$r, $e] = call($client, 'POST', '/activity.json/search?lang=EN&currency=USD', $searchBody);
writeFile(next_(), 'activity-search', 'Activity search',
    ['method' => 'POST', 'path' => '/activity.json/search',
     'summary' => 'Paginated activity search with optional filters/facets.',
     'params' => ['lang' => 'EN', 'currency' => 'USD']],
    $searchBody, $r, $e);

if ($firstActivityId) {
    [$detail, $e] = call($client, 'GET', "/activity.json/$firstActivityId?lang=EN&currency=USD");
    writeFile(next_(), 'activity-by-id', 'Activity detail by ID',
        ['method' => 'GET', 'path' => '/activity.json/{id}',
         'summary' => 'Full ActivityDto including photos, agenda, rates, pricing categories.',
         'params' => ['id' => $firstActivityId, 'lang' => 'EN', 'currency' => 'USD']],
        null, $detail, $e);

    $slug = $detail['body']['slug'] ?? null;
    if ($slug) {
        [$r, $e] = call($client, 'GET', '/activity.json/slug/' . rawurlencode($slug) . '?lang=EN');
        writeFile(next_(), 'activity-by-slug', 'Activity by slug',
            ['method' => 'GET', 'path' => '/activity.json/slug/{slug}',
             'summary' => 'Lookup activity by its human-readable slug.',
             'params' => ['slug' => $slug, 'lang' => 'EN']],
            null, $r, $e);
    }

    $start = gmdate('Y-m-d', strtotime('+1 day'));
    $end   = gmdate('Y-m-d', strtotime('+30 days'));
    [$r, $e] = call($client, 'GET', "/activity.json/$firstActivityId/availabilities?start=$start&end=$end&lang=EN&currency=USD&includeSoldOut=false");
    writeFile(next_(), 'activity-availabilities', 'Activity availabilities (date range)',
        ['method' => 'GET', 'path' => '/activity.json/{id}/availabilities',
         'summary' => 'All ActivityAvailabilityDto records in a date range.',
         'params' => ['id' => $firstActivityId, 'start' => $start, 'end' => $end, 'lang' => 'EN', 'currency' => 'USD']],
        null, $r, $e);

    [$r, $e] = call($client, 'GET', "/activity.json/$firstActivityId/upcoming-availabilities/5?lang=EN&includeSoldOut=false");
    writeFile(next_(), 'activity-upcoming-availabilities', 'Activity upcoming availabilities',
        ['method' => 'GET', 'path' => '/activity.json/{id}/upcoming-availabilities/{max}',
         'summary' => 'Next N upcoming slots — handy for product page.',
         'params' => ['id' => $firstActivityId, 'max' => 5, 'lang' => 'EN', 'includeSoldOut' => false]],
        null, $r, $e);

    [$r, $e] = call($client, 'GET', "/activity.json/$firstActivityId/price-list?currency=USD");
    writeFile(next_(), 'activity-price-list', 'Activity price list',
        ['method' => 'GET', 'path' => '/activity.json/{id}/price-list',
         'summary' => 'Full price grid by date range / rate / pricing category.',
         'params' => ['id' => $firstActivityId, 'currency' => 'USD']],
        null, $r, $e);

    [$r, $e] = call($client, 'GET', "/activity.json/$firstActivityId/pickup-places?lang=EN&currency=USD");
    writeFile(next_(), 'activity-pickup-places', 'Activity pickup / dropoff places',
        ['method' => 'GET', 'path' => '/activity.json/{id}/pickup-places',
         'summary' => 'Pickup / dropoff locations and their price.',
         'params' => ['id' => $firstActivityId, 'lang' => 'EN', 'currency' => 'USD']],
        null, $r, $e);
}

// =====================================================================
// 3) Accommodation
// =====================================================================
echo "[3] accommodation...\n";

$accSearchBody = ['page' => 1, 'pageSize' => 5];
[$accRes, $e] = call($client, 'POST', '/accommodation.json/search?lang=EN&currency=USD', $accSearchBody);
writeFile(next_(), 'accommodation-search', 'Accommodation search',
    ['method' => 'POST', 'path' => '/accommodation.json/search',
     'summary' => 'Paginated accommodation search.',
     'params' => ['lang' => 'EN', 'currency' => 'USD']],
    $accSearchBody, $accRes, $e);

$accFirstId = null;
$accFirstSlug = null;
foreach (($accRes['body']['items'] ?? []) as $item) {
    if (!empty($item['id'])) { $accFirstId = $item['id']; $accFirstSlug = $item['slug'] ?? null; break; }
}

if ($accFirstId) {
    [$r, $e] = call($client, 'GET', "/accommodation.json/$accFirstId?lang=EN&currency=USD");
    writeFile(next_(), 'accommodation-by-id', 'Accommodation detail by ID',
        ['method' => 'GET', 'path' => '/accommodation.json/{id}',
         'params' => ['id' => $accFirstId, 'lang' => 'EN', 'currency' => 'USD']],
        null, $r, $e);

    if ($accFirstSlug) {
        [$r, $e] = call($client, 'GET', '/accommodation.json/slug/' . rawurlencode($accFirstSlug) . '?lang=EN');
        writeFile(next_(), 'accommodation-by-slug', 'Accommodation by slug',
            ['method' => 'GET', 'path' => '/accommodation.json/slug/{slug}',
             'params' => ['slug' => $accFirstSlug]],
            null, $r, $e);
    }

    [$r, $e] = call($client, 'GET', "/accommodation.json/$accFirstId/rooms?lang=EN&currency=USD");
    writeFile(next_(), 'accommodation-rooms', 'Accommodation rooms',
        ['method' => 'GET', 'path' => '/accommodation.json/{id}/rooms',
         'params' => ['id' => $accFirstId]],
        null, $r, $e);

    $checkStart = gmdate('Y-m-d', strtotime('+7 days'));
    $checkEnd   = gmdate('Y-m-d', strtotime('+9 days'));
    [$r, $e] = call($client, 'GET', "/accommodation.json/$accFirstId/check-availability?start=$checkStart&end=$checkEnd&adults=2&lang=EN&currency=USD");
    writeFile(next_(), 'accommodation-check-availability', 'Accommodation check availability',
        ['method' => 'GET', 'path' => '/accommodation.json/{id}/check-availability',
         'params' => ['id' => $accFirstId, 'start' => $checkStart, 'end' => $checkEnd, 'adults' => 2]],
        null, $r, $e);

    $availBody = ['startDate' => $checkStart, 'endDate' => $checkEnd, 'rooms' => [['adults' => 2, 'children' => []]]];
    [$r, $e] = call($client, 'POST', '/accommodation.json/availabilities?lang=EN&currency=USD', $availBody);
    writeFile(next_(), 'accommodation-availabilities', 'Accommodation availabilities',
        ['method' => 'POST', 'path' => '/accommodation.json/availabilities'],
        $availBody, $r, $e);

    $roomBody = ['accommodationId' => $accFirstId, 'startDate' => $checkStart, 'endDate' => $checkEnd, 'rooms' => [['adults' => 2, 'children' => []]]];
    [$r, $e] = call($client, 'POST', '/accommodation.json/check-room-availability?lang=EN&currency=USD', $roomBody);
    writeFile(next_(), 'accommodation-check-room-availability', 'Accommodation check room availability',
        ['method' => 'POST', 'path' => '/accommodation.json/check-room-availability'],
        $roomBody, $r, $e);
} else {
    foreach ([
        ['accommodation-by-id', '/accommodation.json/{id}', 'GET'],
        ['accommodation-by-slug', '/accommodation.json/slug/{slug}', 'GET'],
        ['accommodation-rooms', '/accommodation.json/{id}/rooms', 'GET'],
        ['accommodation-check-availability', '/accommodation.json/{id}/check-availability', 'GET'],
        ['accommodation-availabilities', '/accommodation.json/availabilities', 'POST'],
        ['accommodation-check-room-availability', '/accommodation.json/check-room-availability', 'POST'],
    ] as $row) {
        writeFile(next_(), $row[0], 'Accommodation endpoint ' . $row[1],
            ['method' => $row[2], 'path' => $row[1]],
            null, null, null, 'No accommodation products on this account — endpoint not invoked.');
    }
}

// =====================================================================
// 4) Routes (transport)
// =====================================================================
echo "[4] routes...\n";

[$routes, $e] = call($client, 'GET', '/route.json/list?lang=EN&currency=USD');
writeFile(next_(), 'route-list', 'Transport route list',
    ['method' => 'GET', 'path' => '/route.json/list', 'summary' => 'All sellable transport routes.'],
    null, $routes, $e);

$firstRouteId = null;
if (is_array($routes['body'] ?? null)) {
    if (isset($routes['body']['routes'][0]['id'])) { $firstRouteId = $routes['body']['routes'][0]['id']; }
    elseif (isset($routes['body'][0]['id'])) { $firstRouteId = $routes['body'][0]['id']; }
    elseif (isset($routes['body']['id'])) { $firstRouteId = $routes['body']['id']; }
}

if ($firstRouteId) {
    [$r, $e] = call($client, 'GET', "/route.json/$firstRouteId?lang=EN&currency=USD");
    writeFile(next_(), 'route-by-id', 'Transport route by ID',
        ['method' => 'GET', 'path' => '/route.json/{id}', 'params' => ['id' => $firstRouteId]],
        null, $r, $e);

    $routeAvailBody = [
        'routeId'       => $firstRouteId,
        'departureDate' => gmdate('Y-m-d', strtotime('+7 days')),
        'passengers'    => [['pricingCategoryId' => 1, 'count' => 2]],
    ];
    [$r, $e] = call($client, 'POST', '/route.json/check-availability?lang=EN&currency=USD', $routeAvailBody);
    writeFile(next_(), 'route-check-availability', 'Transport route check availability',
        ['method' => 'POST', 'path' => '/route.json/check-availability'],
        $routeAvailBody, $r, $e);
} else {
    foreach ([
        ['route-by-id', '/route.json/{id}', 'GET'],
        ['route-check-availability', '/route.json/check-availability', 'POST'],
    ] as $row) {
        writeFile(next_(), $row[0], 'Route endpoint ' . $row[1],
            ['method' => $row[2], 'path' => $row[1]],
            null, null, null, 'No transport routes on this account — endpoint not invoked.');
    }
}

// =====================================================================
// 5) Cart flow — actually performed against a fresh sessionId
// =====================================================================
echo "[5] cart flow...\n";

$sessionId = 'wc-allapi-' . bin2hex(random_bytes(6));

// Empty cart fetch
[$r, $e] = call($client, 'GET', '/shopping-cart.json/session/' . $sessionId . '?lang=EN&currency=USD');
writeFile(next_(), 'shopping-cart-empty', 'Shopping cart (empty)',
    ['method' => 'GET', 'path' => '/shopping-cart.json/session/{sessionId}',
     'summary' => 'Fetch a session cart (creates lazily).',
     'params' => ['sessionId' => $sessionId, 'lang' => 'EN', 'currency' => 'USD']],
    null, $r, $e);

// Find a bookable activity (one with prices configured) — use the same strategy as smokeCart.php
$candidates = [120538, 120539, 120540, 97553, 27926, 32978];
$chosen = null;
foreach ($candidates as $cid) {
    [$d, $err] = call($client, 'GET', "/activity.json/$cid?lang=EN&currency=USD");
    if ($err) { continue; }
    $adult = null;
    foreach ($d['body']['pricingCategories'] ?? [] as $pc) {
        if (($pc['ticketCategory'] ?? '') === 'ADULT') { $adult = (int) $pc['id']; break; }
    }
    if (!$adult) { continue; }
    [$av, $err] = call($client, 'GET', "/activity.json/$cid/upcoming-availabilities/5?lang=EN");
    if ($err) { continue; }
    $list = is_array($av['body']) && array_keys($av['body']) === range(0, count($av['body']) - 1) ? $av['body'] : [$av['body']];
    foreach ($list as $a) {
        if (empty($a) || !is_array($a) || !empty($a['soldOut'])) continue;
        if (empty($a['defaultRateId']) && empty($a['rates'][0]['id'])) continue;
        $chosen = [
            'activityId'  => $cid,
            'adultPc'     => $adult,
            'startTimeId' => (int) $a['startTimeId'],
            'rateId'      => (int) ($a['defaultRateId'] ?: $a['rates'][0]['id']),
            'date'        => substr($a['id'], 0, 4) === '' ? '' : substr($a['id'], -8),
        ];
        $chosen['date'] = substr($chosen['date'], 0, 4) . '-' . substr($chosen['date'], 4, 2) . '-' . substr($chosen['date'], 6, 2);
        break 2;
    }
}
if (!$chosen) { fwrite(STDERR, "Could not find a bookable activity for cart flow\n"); }

// Add activity to cart
$cartReq = $chosen ? [
    'activityId'  => $chosen['activityId'],
    'startTimeId' => $chosen['startTimeId'],
    'date'        => $chosen['date'],
    'rateId'      => $chosen['rateId'],
    'pickup'      => false,
    'dropoff'     => false,
    'extras'      => [],
    'pricingCategoryBookings' => [
        ['pricingCategoryId' => $chosen['adultPc'], 'extras' => []],
        ['pricingCategoryId' => $chosen['adultPc'], 'extras' => []],
    ],
] : ['activityId' => 0];
[$addRes, $e] = call($client, 'POST', '/shopping-cart.json/session/' . $sessionId . '/activity?lang=EN&currency=USD', $cartReq);
writeFile(next_(), 'shopping-cart-add-activity', 'Add activity to shopping cart',
    ['method' => 'POST', 'path' => '/shopping-cart.json/session/{sessionId}/activity',
     'summary' => 'Adds one ActivityBookingRequestDto line to the cart.',
     'params' => ['sessionId' => $sessionId, 'lang' => 'EN', 'currency' => 'USD']],
    $cartReq, $addRes, $e);

$activityBookingId = null;
$productConfCode   = null;
if (!empty($addRes['body']['activityBookings'][0]['id'])) {
    $activityBookingId = (int) $addRes['body']['activityBookings'][0]['id'];
    $productConfCode   = $addRes['body']['activityBookings'][0]['productConfirmationCode'] ?? null;
}

// Promo + gift card + affiliate (will fail with invalid codes — captures error shape)
[$r, $e] = call($client, 'GET', "/cart.json/$sessionId/apply-promo-code/SAMPLE_PROMO");
writeFile(next_(), 'cart-apply-promo-code', 'Cart apply promo code',
    ['method' => 'GET', 'path' => '/cart.json/{sessionId}/apply-promo-code/{promoCode}',
     'params' => ['sessionId' => $sessionId, 'promoCode' => 'SAMPLE_PROMO']],
    null, $r, $e, 'Uses an invalid code to capture the error response shape.');

[$r, $e] = call($client, 'GET', "/cart.json/$sessionId/remove-promo-code");
writeFile(next_(), 'cart-remove-promo-code', 'Cart remove promo code',
    ['method' => 'GET', 'path' => '/cart.json/{sessionId}/remove-promo-code',
     'params' => ['sessionId' => $sessionId]],
    null, $r, $e);

[$r, $e] = call($client, 'GET', "/cart.json/$sessionId/apply-gift-card/SAMPLE_GIFT");
writeFile(next_(), 'cart-apply-gift-card', 'Cart apply gift card',
    ['method' => 'GET', 'path' => '/cart.json/{sessionId}/apply-gift-card/{giftCardCode}',
     'params' => ['sessionId' => $sessionId, 'giftCardCode' => 'SAMPLE_GIFT']],
    null, $r, $e, 'Uses an invalid code to capture the error response shape.');

[$r, $e] = call($client, 'GET', "/cart.json/$sessionId/track-affiliate/SAMPLE_AFFILIATE");
writeFile(next_(), 'cart-track-affiliate', 'Cart track affiliate',
    ['method' => 'GET', 'path' => '/cart.json/{sessionId}/track-affiliate/{affiliateCode}',
     'params' => ['sessionId' => $sessionId, 'affiliateCode' => 'SAMPLE_AFFILIATE']],
    null, $r, $e);

[$r, $e] = call($client, 'GET', "/cart.json/$sessionId");
writeFile(next_(), 'cart-get', 'Cart (legacy /cart.json get)',
    ['method' => 'GET', 'path' => '/cart.json/{sessionId}',
     'params' => ['sessionId' => $sessionId]],
    null, $r, $e);

// Add activity via the legacy /cart.json route (vs /shopping-cart.json)
if ($chosen) {
    [$r, $e] = call($client, 'POST', "/cart.json/$sessionId/activity?lang=EN&currency=USD", $cartReq);
    writeFile(next_(), 'cart-activity-add-legacy', 'Cart add activity (legacy /cart.json path)',
        ['method' => 'POST', 'path' => '/cart.json/{sessionId}/activity',
         'params' => ['sessionId' => $sessionId]],
        $cartReq, $r, $e);
}

// Questions
[$qRes, $e] = call($client, 'GET', "/question.json/shopping-cart/$sessionId?lang=EN");
writeFile(next_(), 'question-shopping-cart', 'Questions for shopping cart',
    ['method' => 'GET', 'path' => '/question.json/shopping-cart/{sessionId}',
     'summary' => 'Returns required main-contact + per-product + per-passenger question specs.',
     'params' => ['sessionId' => $sessionId, 'lang' => 'EN']],
    null, $qRes, $e);

if ($activityBookingId) {
    [$r, $e] = call($client, 'GET', "/question.json/activity-booking/$activityBookingId?lang=EN");
    writeFile(next_(), 'question-activity-booking', 'Questions for one activity booking',
        ['method' => 'GET', 'path' => '/question.json/activity-booking/{activityBookingId}',
         'params' => ['activityBookingId' => $activityBookingId]],
        null, $r, $e);
}

// Checkout options
[$coRes, $e] = call($client, 'GET', "/checkout.json/options/shopping-cart/$sessionId");
writeFile(next_(), 'checkout-options-shopping-cart', 'Checkout options for shopping cart',
    ['method' => 'GET', 'path' => '/checkout.json/options/shopping-cart/{sessionId}',
     'summary' => 'Returns allowed CheckoutOption[] for this cart + required questions.',
     'params' => ['sessionId' => $sessionId]],
    null, $coRes, $e);

// Checkout options for a direct (cartless) booking request
$directBookingReq = $chosen ? [
    'directBooking' => [
        'activityBookings' => [[
            'activityId'  => $chosen['activityId'],
            'startTimeId' => $chosen['startTimeId'],
            'date'        => $chosen['date'],
            'rateId'      => $chosen['rateId'],
            'pricingCategoryBookings' => [
                ['pricingCategoryId' => $chosen['adultPc'], 'extras' => []],
            ],
        ]],
        'mainContactDetails' => [],
    ],
    'currency' => 'USD',
] : ['directBooking' => ['activityBookings' => []], 'currency' => 'USD'];
[$r, $e] = call($client, 'POST', '/checkout.json/options/booking-request', $directBookingReq);
writeFile(next_(), 'checkout-options-booking-request', 'Checkout options for direct booking request',
    ['method' => 'POST', 'path' => '/checkout.json/options/booking-request',
     'summary' => 'Like the cart variant but for a one-shot BookingRequest.'],
    $directBookingReq, $r, $e);

// =====================================================================
// 6) Booking search + reserved listing (read-only)
// =====================================================================
echo "[6] booking search...\n";

$bookingSearchBody = ['pageSize' => 5, 'page' => 1];
[$r, $e] = call($client, 'POST', '/booking.json/booking-search', $bookingSearchBody);
writeFile(next_(), 'booking-search', 'Booking search',
    ['method' => 'POST', 'path' => '/booking.json/booking-search',
     'summary' => 'Search existing bookings (filters in body).'],
    $bookingSearchBody, $r, $e);

$productBookingSearchBody = ['pageSize' => 5, 'page' => 1];
[$r, $e] = call($client, 'POST', '/booking.json/product-booking-search', $productBookingSearchBody);
writeFile(next_(), 'product-booking-search', 'Product booking search',
    ['method' => 'POST', 'path' => '/booking.json/product-booking-search',
     'summary' => 'Search at product-booking grain (one row per activity/route line).'],
    $productBookingSearchBody, $r, $e);

[$r, $e] = call($client, 'GET', "/booking.json/guest/$sessionId/reserved?currency=USD");
writeFile(next_(), 'booking-guest-reserved', 'Guest reserved bookings for session',
    ['method' => 'GET', 'path' => '/booking.json/guest/{sessionId}/reserved',
     'params' => ['sessionId' => $sessionId, 'currency' => 'USD']],
    null, $r, $e);

// Try reading a booking by the cart's productConfirmationCode (cart-state) just to capture the shape
if ($productConfCode) {
    [$r, $e] = call($client, 'GET', "/booking.json/activity-booking/" . rawurlencode($productConfCode));
    writeFile(next_(), 'booking-activity-booking-by-code', 'Activity booking by productConfirmationCode (CART state)',
        ['method' => 'GET', 'path' => '/booking.json/activity-booking/{id}',
         'params' => ['id' => $productConfCode]],
        null, $r, $e, 'Calling while booking is in CART state (not yet reserved/confirmed).');
}

// =====================================================================
// 7) Cleanup: remove the cart line we added (also exercises remove-activity)
// =====================================================================
echo "[7] cleanup remove...\n";

if ($activityBookingId) {
    [$r, $e] = call($client, 'GET', "/shopping-cart.json/session/$sessionId/remove-activity/$activityBookingId?lang=EN&currency=USD");
    writeFile(next_(), 'shopping-cart-remove-activity', 'Remove activity from shopping cart',
        ['method' => 'GET', 'path' => '/shopping-cart.json/session/{sessionId}/remove-activity/{activityBookingId}',
         'params' => ['sessionId' => $sessionId, 'activityBookingId' => $activityBookingId]],
        null, $r, $e);
}

// Cart-level remove via /cart.json (uses productBookingConfirmationCode)
if ($productConfCode) {
    [$r, $e] = call($client, 'GET', "/cart.json/$sessionId/remove/" . rawurlencode($productConfCode));
    writeFile(next_(), 'cart-remove', 'Cart remove (legacy /cart.json/{sessionId}/remove/{productConfirmationCode})',
        ['method' => 'GET', 'path' => '/cart.json/{sessionId}/remove/{productBookingConfirmationCode}',
         'params' => ['sessionId' => $sessionId, 'productBookingConfirmationCode' => $productConfCode]],
        null, $r, $e);
}

// Final summary
$elapsed = round(microtime(true) - $startedAt, 2);
echo "\nWrote " . count($index) . " endpoint files in {$elapsed}s\n";

// Persist index summary as JSON for the INDEX.md generator
file_put_contents("$outDir/_index.json", json_encode($index, JSON_PRETTY_PRINT));
echo "Index data -> apiCalls/_index.json\n";

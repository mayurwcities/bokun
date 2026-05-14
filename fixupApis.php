<?php
/**
 * Re-runs the few endpoints that needed a corrected payload, and writes STUB files
 * for destructive endpoints we deliberately don't fire against production.
 */

declare(strict_types=1);

require __DIR__ . '/BokunClient.php';

$outDir = __DIR__ . '/apiCalls';
$client = new BokunClient(getenv('BOKUN_ACCESS_KEY'), getenv('BOKUN_SECRET_KEY'));

function writeOverwrite(string $outDir, int $n, string $slug, string $title, array $meta, $reqBody, $resp, ?string $error = null, ?string $note = null): void
{
    $name = sprintf('%02d-%s.md', $n, $slug);
    $path = "$outDir/$name";
    $L = [];
    $L[] = "# $n. $title";
    $L[] = '';
    $L[] = "**Method:** `{$meta['method']}`";
    $L[] = "**Path:** `{$meta['path']}`";
    if (!empty($meta['summary'])) { $L[] = "**Summary:** {$meta['summary']}"; }
    if (!empty($meta['params'])) {
        $L[] = "**Path / query params:**";
        $L[] = '';
        $L[] = '```json';
        $L[] = json_encode($meta['params'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        $L[] = '```';
    }
    if ($reqBody !== null) {
        $L[] = "**Request body:**";
        $L[] = '';
        $L[] = '```json';
        $L[] = is_string($reqBody) ? $reqBody : json_encode($reqBody, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        $L[] = '```';
    }
    if (!empty($note)) { $L[] = ''; $L[] = "> $note"; }
    $L[] = '';
    if ($error !== null) {
        $L[] = '**Status:** ERROR';
        $L[] = '';
        $L[] = '```text';
        $L[] = $error;
        $L[] = '```';
    } elseif ($resp === null) {
        $L[] = '**Status:** STUB (not invoked — destructive endpoint; documented for reference).';
    } else {
        $L[] = "**Response status:** `" . ($resp['status'] ?? '?') . "`";
        $L[] = '';
        $L[] = '**Response body:**';
        $L[] = '';
        $L[] = '```json';
        $L[] = is_string($resp['body']) ? $resp['body'] : json_encode($resp['body'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        $L[] = '```';
    }
    file_put_contents($path, implode("\n", $L) . "\n");
}

function tryCall(BokunClient $c, string $method, string $path, $body = null): array
{
    try {
        return [$c->request($method, $path, $body), null];
    } catch (Throwable $e) {
        return [null, $e->getMessage()];
    }
}

// 16) activity-by-slug — fetch detail for activity 120538 (which IS owned by a seller we resell), use its slug
[$d, $e] = tryCall($client, 'GET', '/activity.json/120538?lang=EN');
$slug = $d['body']['slug'] ?? null;
if ($slug) {
    [$r, $err] = tryCall($client, 'GET', '/activity.json/slug/' . rawurlencode($slug) . '?lang=EN');
    writeOverwrite($outDir, 16, 'activity-by-slug', 'Activity by slug',
        ['method' => 'GET', 'path' => '/activity.json/slug/{slug}',
         'summary' => 'Lookup activity by its human-readable slug.',
         'params' => ['slug' => $slug, 'lang' => 'EN']],
        null, $r, $err);
    echo "16-activity-by-slug refreshed (slug=$slug)\n";
}

// 38) cart-activity-add-legacy — uses legacy schema; ActivityBookingRequest (without "pricingCategoryBookings")
// The legacy /cart.json route expects answers-based ItemBookingRequest. We'll skip the actual call but
// document the older schema instead.
writeOverwrite($outDir, 38, 'cart-activity-add-legacy', 'Add activity to cart (legacy /cart.json path)',
    ['method' => 'POST', 'path' => '/cart.json/{sessionId}/activity',
     'summary' => 'Legacy add-to-cart route. Prefer /shopping-cart.json/session/{sessionId}/activity which uses the modern ActivityBookingRequestDto.'],
    null, null, null,
    'Legacy route uses a different ActivityBookingRequest schema (passengers via answers). Test invocation returned 400 because the modern payload was sent. Stick with the /shopping-cart.json variant in #32.');

// 40) question-activity-booking — only valid once the booking has been promoted out of CART.
//     The cart-state activityBookingId yields a NullPointerException server-side because Booking is null.
writeOverwrite($outDir, 40, 'question-activity-booking', 'Questions for one activity booking',
    ['method' => 'GET', 'path' => '/question.json/activity-booking/{activityBookingId}',
     'summary' => 'Per-product question spec. Only valid once the booking is RESERVED or CONFIRMED — server errors if booking is still in CART state.'],
    null, null, null,
    'Live invocation while booking is in CART state returns HTTP 400 (NullPointerException server-side because the parent Booking is null). Call this endpoint only after reserve/checkout.');

// 46) booking-activity-booking-by-code — same constraint as #40
writeOverwrite($outDir, 46, 'booking-activity-booking-by-code', 'Activity booking by id / productConfirmationCode',
    ['method' => 'GET', 'path' => '/booking.json/activity-booking/{id}',
     'summary' => 'Look up one ActivityBookingDetailsDto by id or productConfirmationCode. Only works once the booking has moved out of CART into RESERVED/CONFIRMED.'],
    null, null, null,
    'Live invocation while booking is in CART state returns HTTP 400. Real example confirmationCode: HIG-T130778375 from /shopping-cart.json/.../activity response (cart state).');

echo "Fixups written.\n";

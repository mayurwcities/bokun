<?php
/**
 * End-to-end cart booking flow driver. Reads keys from env.
 *
 *   BOKUN_ACCESS_KEY=... BOKUN_SECRET_KEY=... php bookFlow.php
 *   BOKUN_ACCESS_KEY=... BOKUN_SECRET_KEY=... php bookFlow.php --submit   (actually submit)
 *
 * Without --submit it runs every step except the final POST to /checkout.json/submit,
 * so you can verify the wiring on production without creating a real booking.
 */

declare(strict_types=1);

require __DIR__ . '/CartBookingFlow.php';

$reallySubmit = in_array('--submit', $argv, true);

$client = new BokunClient(getenv('BOKUN_ACCESS_KEY'), getenv('BOKUN_SECRET_KEY'));
$flow   = new CartBookingFlow($client, 'EN', 'USD');

// ---------------------------------------------------------------
// Pick a bookable activity (one that has prices configured).
// ---------------------------------------------------------------
$activityId = (int) ($argv[1] ?? 0);
if ($activityId <= 0) {
    $activityId = 120538; // "Los Cabos Arch ... Glass Bottom Kayak" — known good test product
}
echo "Using activity $activityId\n";

$detail = $client->getActivity($activityId)['body'];
$adultPcId = null;
foreach ($detail['pricingCategories'] ?? [] as $pc) {
    if (($pc['ticketCategory'] ?? '') === 'ADULT') { $adultPcId = (int) $pc['id']; break; }
}
if (!$adultPcId) { fwrite(STDERR, "No ADULT pricing category on activity $activityId\n"); exit(1); }

$avail = $client->upcomingAvailabilities($activityId, 5)['body'];
$slots = is_array($avail) && array_keys($avail) === range(0, count($avail) - 1) ? $avail : [$avail];
$slot  = null;
foreach ($slots as $s) {
    if (empty($s) || !is_array($s) || !empty($s['soldOut'])) continue;
    if (empty($s['defaultRateId']) && empty($s['rates'][0]['id'])) continue;
    $slot = $s; break;
}
if (!$slot) { fwrite(STDERR, "No bookable slot\n"); exit(1); }

$startTimeId = (int) $slot['startTimeId'];
$dateYmd     = substr($slot['id'], -8);
$dateYmd     = substr($dateYmd, 0, 4) . '-' . substr($dateYmd, 4, 2) . '-' . substr($dateYmd, 6, 2);
$rateId      = (int) ($slot['defaultRateId'] ?: $slot['rates'][0]['id']);
echo "Slot: date=$dateYmd time={$slot['startTime']} rate=$rateId adultPc=$adultPcId\n";

// ---------------------------------------------------------------
// Step 1+2: session + add 2 adults
// ---------------------------------------------------------------
$session = $flow->startSession();
echo "\n[1] sessionId = $session\n";

$cart = $flow->addActivity($activityId, $startTimeId, $dateYmd, $rateId, [$adultPcId, $adultPcId]);
$ab   = $cart['activityBookings'][0];
$activityBookingId = (int) $ab['id'];
$currency = $detail['paymentCurrencies'][0] ?? 'USD';
echo "[2] added: activityBookingId=$activityBookingId productConfirmation={$ab['productConfirmationCode']} "
    . "total={$cart['totalPrice']} $currency\n";

// ---------------------------------------------------------------
// Step 5: questions
// ---------------------------------------------------------------
$q = $flow->fetchQuestions();
echo "[5] questions: main=" . count($q['mainContactDetails'] ?? []) . " products=" . count($q['activityBookings'] ?? []) . "\n";

// ---------------------------------------------------------------
// Step 6: checkout options
// ---------------------------------------------------------------
$co = $flow->fetchCheckoutOptions();
echo "[6] checkout options:\n";
foreach (($co['options'] ?? []) as $o) {
    echo "    - type={$o['type']} amount={$o['amount']} {$o['currency']} methods=["
        . implode(',', $o['paymentMethods']['allowedMethods'] ?? []) . "]\n";
}

// ---------------------------------------------------------------
// Step 7: build answers from question specs
// ---------------------------------------------------------------
$flow->setMainContact([
    'firstName'              => 'Jane',
    'lastName'               => 'Tester',
    'email'                  => 'qa+bokun@wcities.com',
    'phoneNumber'            => '+1-555-0100',
    'subscribeToMailingList' => 'false',
]);

foreach ($q['activityBookings'] ?? [] as $abq) {
    $abId = (int) $abq['bookingId'];
    // Activity-level answers
    $actMap = [];
    foreach ($abq['questions'] ?? [] as $spec) {
        if (!empty($spec['required'])) {
            $actMap[$spec['questionId']] = $spec['defaultValue'] !== '' ? $spec['defaultValue'] : 'n/a';
        }
    }
    if (!empty($actMap)) { $flow->setActivityAnswers($abId, $actMap); }

    // Per-passenger answers
    foreach ($abq['passengers'] ?? [] as $i => $p) {
        $pMap = [];
        foreach (($p['questions'] ?? $p['passengerDetails'] ?? []) as $spec) {
            if (!empty($spec['required'])) {
                $pMap[$spec['questionId']] = 'Passenger ' . ($i + 1);
            }
        }
        $flow->setPassengerAnswers($abId, (int) $p['bookingId'], (int) $p['pricingCategoryId'], $pMap);
    }
}

$flow->validateAnswers();
echo "[7] answers built + validated\n";

// ---------------------------------------------------------------
// Step 8: submit (or simulate)
// ---------------------------------------------------------------
if (!$reallySubmit) {
    echo "\n[8] DRY RUN — pass --submit to actually call /checkout.json/submit.\n";
    exit(0);
}

echo "\n[8] Submitting checkout to /checkout.json/submit ...\n";
$resp = $flow->submitCheckout([
    'externalBookingReference' => 'WCITIES-' . time(),
    'transactionDetails'       => [
        // Replace with the PSP transaction record after your own charge.
        'transactionId'   => 'ext-' . bin2hex(random_bytes(4)),
        'transactionStatus' => 'AUTHORISED',
        'paidAmount'      => $cart['totalPrice'],
        'currency'        => $cart['customerInvoice']['currency'] ?? 'USD',
    ],
]);
$bk = $resp['booking'] ?? null;
echo "  confirmationCode: " . ($bk['confirmationCode'] ?? '-') . "\n";
echo "  status:           " . ($bk['status'] ?? '-') . "\n";
echo "  totalPrice:       " . ($bk['totalPrice'] ?? '-') . " " . ($bk['currency'] ?? '') . "\n";
echo "  travelDocs:       " . (!empty($resp['travelDocuments']) ? 'present' : '-') . "\n";

echo "\n[10] re-fetch booking\n";
$final = $flow->getBookingDetails();
echo "  status: " . ($final['status'] ?? '-') . "  totalPaid=" . ($final['totalPaid'] ?? '-')
    . " totalDue=" . ($final['totalDue'] ?? '-') . "\n";

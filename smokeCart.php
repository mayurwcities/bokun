<?php
declare(strict_types=1);
require __DIR__ . '/BokunClient.php';

$bokun = new BokunClient(getenv('BOKUN_ACCESS_KEY'), getenv('BOKUN_SECRET_KEY'));

// Try several activities until one accepts add-to-cart (some demo suppliers have no prices).
$candidates = [120538, 120539, 120540, 97553, 27926, 32978, 952588, 1158410, 1082450, 1082449];

foreach ($candidates as $activityId) {
    echo "\n========== Trying activity $activityId ==========\n";

    try {
        $activity = $bokun->getActivity($activityId, ['lang' => 'EN', 'currency' => 'USD'])['body'];
    } catch (Throwable $e) {
        echo "  detail fetch failed: " . $e->getMessage() . "\n";
        continue;
    }

    $adultPc = null;
    foreach ($activity['pricingCategories'] ?? [] as $pc) {
        if (($pc['ticketCategory'] ?? '') === 'ADULT') { $adultPc = (int) $pc['id']; break; }
    }
    if (!$adultPc) {
        echo "  no ADULT pricing category; skip\n";
        continue;
    }

    try {
        $avail = $bokun->upcomingAvailabilities($activityId, 5)['body'];
    } catch (Throwable $e) {
        echo "  availability fetch failed: " . $e->getMessage() . "\n";
        continue;
    }
    $list = is_array($avail) && array_keys($avail) === range(0, count($avail) - 1) ? $avail : [$avail];
    $picked = null;
    foreach ($list as $a) {
        if (empty($a) || !is_array($a)) continue;
        if (!empty($a['soldOut'])) continue;
        if (empty($a['defaultRateId']) && empty($a['rates'][0]['id'])) continue;
        $picked = $a;
        break;
    }
    if (!$picked) { echo "  no usable slot\n"; continue; }

    $dateIso = substr($picked['id'], -8);
    $dateIso = substr($dateIso, 0, 4) . '-' . substr($dateIso, 4, 2) . '-' . substr($dateIso, 6, 2);
    $rateId  = (int) ($picked['defaultRateId'] ?: $picked['rates'][0]['id']);
    $startTimeId = (int) $picked['startTimeId'];

    echo "  slot: startTimeId=$startTimeId date=$dateIso rateId=$rateId adultPc=$adultPc\n";

    $sessionId = 'wc-test-' . bin2hex(random_bytes(6));
    $req = [
        'activityId'  => $activityId,
        'startTimeId' => $startTimeId,
        'date'        => $dateIso,
        'rateId'      => $rateId,
        'pickup'      => false,
        'dropoff'     => false,
        'extras'      => [],
        'pricingCategoryBookings' => [
            ['pricingCategoryId' => $adultPc, 'extras' => []],
            ['pricingCategoryId' => $adultPc, 'extras' => []],
        ],
    ];

    try {
        $cart = $bokun->addActivityToCart($sessionId, $req, ['lang' => 'EN', 'currency' => 'USD'])['body'];
        echo "  CART OK size={$cart['size']} total={$cart['totalPrice']}\n";
        file_put_contents('/tmp/bokun-cart.json', json_encode($cart, JSON_PRETTY_PRINT));

        // Pull questions
        $q = $bokun->get('/question.json/shopping-cart/' . $sessionId . '?lang=EN')['body'];
        file_put_contents('/tmp/bokun-questions.json', json_encode($q, JSON_PRETTY_PRINT));
        echo "  questions: mainContact=" . count($q['mainContactDetails'] ?? []) . " products=" . count($q['activityBookings'] ?? []) . "\n";

        // Checkout options
        $co = $bokun->checkoutOptions($sessionId)['body'];
        file_put_contents('/tmp/bokun-checkout-options.json', json_encode($co, JSON_PRETTY_PRINT));
        echo "  checkout options: " . count($co['options'] ?? []) . "\n";
        foreach (($co['options'] ?? []) as $o) {
            echo "    - type={$o['type']} amount={$o['amount']} {$o['currency']} methods=["
                . implode(',', $o['paymentMethods']['allowedMethods'] ?? []) . "]\n";
        }

        echo "\n\n*** Use activityId=$activityId  sessionId=$sessionId for further tests ***\n";
        echo "Saved: /tmp/bokun-cart.json /tmp/bokun-questions.json /tmp/bokun-checkout-options.json\n";
        exit(0);
    } catch (Throwable $e) {
        echo "  add-to-cart FAILED: " . substr($e->getMessage(), 0, 220) . "\n";
    }
}

echo "\nNo activity could be added.\n";
exit(2);

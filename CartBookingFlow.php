<?php
/**
 * Cart-based booking flow for Bokun REST v1 (PHP 7.3).
 *
 * Walks every step of the canonical cart flow:
 *
 *   1. startSession()                — generates a sessionId
 *   2. addActivity(...)              — adds one activity line; repeat for multi-product carts
 *   3. removeActivity(...)           — remove a line if needed
 *   4. applyPromoCode($code)         — optional
 *   5. fetchQuestions()              — returns required question specs
 *   6. fetchCheckoutOptions()        — returns allowed payment options
 *   7. answer(...)                   — collect main-contact + per-passenger answers
 *   8. submitCheckout($externalRef)  — sends answers + payment intent
 *   9. recordExternalPayment(...)    — for RESERVE_FOR_EXTERNAL_PAYMENT, posts transaction details
 *   10. getBooking()                 — final BookingDetailsDto fetch
 *
 * All Bokun calls go through BokunClient (HMAC signed).
 */

declare(strict_types=1);

require_once __DIR__ . '/BokunClient.php';

class CartBookingFlow
{
    /** @var BokunClient */ private $client;
    /** @var string */ private $sessionId;
    /** @var string */ private $lang;
    /** @var string */ private $currency;
    /** @var array|null */ private $cart;
    /** @var array|null */ private $questions;
    /** @var array|null */ private $checkout;
    /** @var array */ private $answers = [
        'mainContactDetails' => [],
        'activityBookings'   => [], // keyed by activity bookingId
    ];
    /** @var string|null */ private $confirmationCode;
    /** @var array|null */ private $bookingDetails;

    public function __construct(BokunClient $client, string $lang = 'EN', string $currency = 'USD')
    {
        $this->client   = $client;
        $this->lang     = $lang;
        $this->currency = $currency;
    }

    // 1 -----------------------------------------------------------------
    public function startSession(?string $sessionId = null): string
    {
        if ($sessionId === null) {
            $sessionId = 'wc-' . bin2hex(random_bytes(12));
        }
        $this->sessionId = $sessionId;
        return $sessionId;
    }

    public function getSessionId(): string
    {
        if (empty($this->sessionId)) {
            throw new RuntimeException('Call startSession() first');
        }
        return $this->sessionId;
    }

    // 2 -----------------------------------------------------------------
    /**
     * Add one activity line to the cart.
     *
     * $passengers is an array of pricing-category IDs, one entry per passenger:
     *   [ $adultPcId, $adultPcId, $childPcId ]
     * Each entry becomes an ActivityPricingCategoryBookingRequestDto.
     */
    public function addActivity(
        int $activityId,
        int $startTimeId,
        string $dateYmd,
        int $rateId,
        array $passengers,
        array $opts = []
    ): array {
        $req = [
            'activityId'  => $activityId,
            'startTimeId' => $startTimeId,
            'date'        => $dateYmd,
            'rateId'      => $rateId,
            'pickup'      => (bool) ($opts['pickup'] ?? false),
            'dropoff'     => (bool) ($opts['dropoff'] ?? false),
            'extras'      => $opts['extras'] ?? [],
            'pricingCategoryBookings' => array_map(function (int $pcId) {
                return ['pricingCategoryId' => $pcId, 'extras' => []];
            }, $passengers),
        ];

        if (!empty($opts['pickupPlaceId']))          { $req['pickupPlaceId']          = (int) $opts['pickupPlaceId']; }
        if (!empty($opts['pickupPlaceDescription'])) { $req['pickupPlaceDescription'] = (string) $opts['pickupPlaceDescription']; }
        if (!empty($opts['pickupPlaceRoomNumber'])) { $req['pickupPlaceRoomNumber']  = (string) $opts['pickupPlaceRoomNumber']; }
        if (!empty($opts['dropoffPlaceId']))         { $req['dropoffPlaceId']         = (int) $opts['dropoffPlaceId']; }
        if (!empty($opts['dropoffPlaceDescription'])){ $req['dropoffPlaceDescription']= (string) $opts['dropoffPlaceDescription']; }
        if (!empty($opts['flexibleDayOption']))      { $req['flexibleDayOption']      = (string) $opts['flexibleDayOption']; }

        $params = ['lang' => $this->lang, 'currency' => $this->currency];
        if (!empty($opts['trackingCode'])) { $params['trackingCode'] = $opts['trackingCode']; }

        $this->cart = $this->client
            ->addActivityToCart($this->getSessionId(), $req, $params)['body'];

        return $this->cart;
    }

    // 3 -----------------------------------------------------------------
    public function removeActivity(int $activityBookingId): array
    {
        $this->cart = $this->client
            ->removeActivityFromCart($this->getSessionId(), $activityBookingId, [
                'lang' => $this->lang, 'currency' => $this->currency,
            ])['body'];
        return $this->cart;
    }

    public function refreshCart(): array
    {
        $this->cart = $this->client
            ->getCart($this->getSessionId(), ['lang' => $this->lang, 'currency' => $this->currency])['body'];
        return $this->cart;
    }

    public function getCart(): array
    {
        if ($this->cart === null) {
            $this->refreshCart();
        }
        return $this->cart;
    }

    // 4 -----------------------------------------------------------------
    public function applyPromoCode(string $code): array
    {
        $res = $this->client->get('/cart.json/' . rawurlencode($this->getSessionId())
            . '/apply-promo-code/' . rawurlencode($code))['body'];
        $this->cart = $res;
        return $res;
    }

    // 5 -----------------------------------------------------------------
    public function fetchQuestions(): array
    {
        $this->questions = $this->client->get('/question.json/shopping-cart/'
            . rawurlencode($this->getSessionId()) . '?lang=' . rawurlencode($this->lang))['body'];
        return $this->questions;
    }

    public function getQuestions(): array
    {
        return $this->questions ?? $this->fetchQuestions();
    }

    // 6 -----------------------------------------------------------------
    public function fetchCheckoutOptions(): array
    {
        $this->checkout = $this->client->checkoutOptions($this->getSessionId())['body'];
        return $this->checkout;
    }

    public function getCheckoutOptions(): array
    {
        return $this->checkout ?? $this->fetchCheckoutOptions();
    }

    // 7 -----------------------------------------------------------------
    /**
     * Set main-contact answers. Provide map of questionId => value(s).
     * Example: ['firstName'=>'Jane','lastName'=>'Doe','email'=>'j@x','phoneNumber'=>'+1-555-0100']
     */
    public function setMainContact(array $map): void
    {
        $this->answers['mainContactDetails'] = self::mapToAnswerArray($map);
    }

    /**
     * Set per-product activity-level answers (the `questions` array on each activityBooking).
     * $activityBookingId is the cart item id (cart.activityBookings[].id).
     */
    public function setActivityAnswers(int $activityBookingId, array $map): void
    {
        $this->ensureActivityEntry($activityBookingId);
        $this->answers['activityBookings'][$activityBookingId]['answers']
            = self::mapToAnswerArray($map);
    }

    /**
     * Set per-passenger answers.
     * $passengerBookingId is the `bookingId` returned inside questions.activityBookings[].passengers[].
     * $pricingCategoryId must match what came back in the question spec.
     */
    public function setPassengerAnswers(int $activityBookingId, int $passengerBookingId, int $pricingCategoryId, array $map): void
    {
        $this->ensureActivityEntry($activityBookingId);
        $this->answers['activityBookings'][$activityBookingId]['passengers'][] = [
            'bookingId'         => $passengerBookingId,
            'pricingCategoryId' => $pricingCategoryId,
            'passengerDetails'  => self::mapToAnswerArray($map),
            'answers'           => [],
            'extras'            => [],
        ];
    }

    private function ensureActivityEntry(int $activityBookingId): void
    {
        if (!isset($this->answers['activityBookings'][$activityBookingId])) {
            $this->answers['activityBookings'][$activityBookingId] = [
                'bookingId'    => $activityBookingId,
                'activityId'   => null,
                'answers'      => [],
                'passengers'   => [],
                'pickupAnswers'  => [],
                'dropoffAnswers' => [],
            ];
        }
    }

    // 8 -----------------------------------------------------------------
    /**
     * Submit checkout. By default uses CUSTOMER_FULL_PAYMENT + the first allowed payment method.
     * Returns CheckoutResponse: { booking: BookingDetailsDto, bookingHash, redirectRequest?, travelDocuments? }
     *
     * Options:
     *   externalBookingReference: your order id
     *   checkoutOption:           override (default: CUSTOMER_FULL_PAYMENT)
     *   paymentMethod:            override (default: first allowedMethod)
     *   transactionDetails:       array — required if paymentMethod is CARD / RESERVE_FOR_EXTERNAL_PAYMENT
     *                                     after collecting payment elsewhere.
     *   sendNotificationToMainContact: bool (default true)
     */
    public function submitCheckout(array $opts = []): array
    {
        $options = $this->getCheckoutOptions();
        $optionList = $options['options'] ?? [];
        if (empty($optionList)) {
            throw new RuntimeException('No checkout options returned for this cart');
        }

        $optType = $opts['checkoutOption'] ?? 'CUSTOMER_FULL_PAYMENT';
        $picked  = null;
        foreach ($optionList as $o) {
            if ($o['type'] === $optType) { $picked = $o; break; }
        }
        if (!$picked) { $picked = $optionList[0]; $optType = $picked['type']; }

        $paymentMethod = $opts['paymentMethod']
            ?? ($picked['paymentMethods']['allowedMethods'][0] ?? 'RESERVE_FOR_EXTERNAL_PAYMENT');

        $bookingAnswers = [
            'mainContactDetails' => $this->answers['mainContactDetails'],
            'activityBookings'   => array_values(array_map(function ($a) {
                return [
                    'bookingId'      => $a['bookingId'],
                    'answers'        => $a['answers'],
                    'passengers'     => $a['passengers'],
                    'pickupAnswers'  => $a['pickupAnswers'],
                    'dropoffAnswers' => $a['dropoffAnswers'],
                ];
            }, $this->answers['activityBookings'])),
        ];

        $checkoutRequest = [
            'checkoutOption' => $optType,
            'paymentMethod'  => $paymentMethod,
            'source'         => 'SHOPPING_CART',
            'shoppingCart'   => [
                'uuid'                     => $this->getSessionId(),
                'externalBookingReference' => $opts['externalBookingReference'] ?? null,
                'bookingAnswers'           => $bookingAnswers,
            ],
            'sendNotificationToMainContact' => $opts['sendNotificationToMainContact'] ?? true,
            'showPricesInNotification'      => $opts['showPricesInNotification'] ?? true,
            'amount'                        => $picked['amount'],
            'currency'                      => $picked['currency'],
        ];

        if (!empty($opts['transactionDetails'])) {
            $checkoutRequest['transactionDetails'] = $opts['transactionDetails'];
        }
        if (!empty($opts['affiliateCode'])) {
            $checkoutRequest['affiliateCode'] = $opts['affiliateCode'];
        }
        if (!empty($opts['successUrl'])) { $checkoutRequest['successUrl'] = $opts['successUrl']; }
        if (!empty($opts['errorUrl']))   { $checkoutRequest['errorUrl']   = $opts['errorUrl']; }
        if (!empty($opts['cancelUrl']))  { $checkoutRequest['cancelUrl']  = $opts['cancelUrl']; }

        $resp = $this->client->submitCheckout($checkoutRequest, ['lang' => $this->lang])['body'];

        if (!empty($resp['booking']['confirmationCode'])) {
            $this->confirmationCode = (string) $resp['booking']['confirmationCode'];
            $this->bookingDetails   = $resp['booking'];
        }
        return $resp;
    }

    // 9 -----------------------------------------------------------------
    /**
     * After taking payment externally (PSP charge), tell Bokun about the transaction so
     * the booking moves out of RESERVED into CONFIRMED. Use when paymentMethod was
     * RESERVE_FOR_EXTERNAL_PAYMENT and the booking is still in reserved state.
     */
    public function confirmReservedExternalPayment(array $transactionDetails, ?string $externalRef = null): array
    {
        if (empty($this->confirmationCode)) {
            throw new RuntimeException('No confirmationCode known — call submitCheckout() first');
        }
        $body = [
            'transactionDetails'           => $transactionDetails,
            'externalBookingReference'     => $externalRef,
            'sendNotificationToMainContact'=> true,
            'showPricesInNotification'     => true,
            'amount'                       => $this->bookingDetails['totalPrice'] ?? null,
            'currency'                     => $this->bookingDetails['currency']   ?? null,
        ];
        return $this->client->confirmReservedCheckout($this->confirmationCode, $body)['body'];
    }

    // 10 ----------------------------------------------------------------
    public function getBookingDetails(): array
    {
        if (empty($this->confirmationCode)) {
            throw new RuntimeException('No confirmationCode known yet');
        }
        $this->bookingDetails = $this->client->getBooking($this->confirmationCode)['body'];
        return $this->bookingDetails;
    }

    public function getConfirmationCode(): ?string
    {
        return $this->confirmationCode;
    }

    // -------------------------------------------------------------------

    public static function mapToAnswerArray(array $map): array
    {
        $out = [];
        foreach ($map as $qid => $val) {
            $values = is_array($val) ? array_map('strval', $val) : [(string) $val];
            $out[] = ['questionId' => (string) $qid, 'values' => $values];
        }
        return $out;
    }

    /**
     * Validate that every required question has been answered. Throws on missing.
     * Call AFTER fetchQuestions() and AFTER all set*Answers().
     */
    public function validateAnswers(): void
    {
        $q = $this->getQuestions();
        $errors = [];

        $answeredMain = $this->indexAnswers($this->answers['mainContactDetails']);
        foreach ($q['mainContactDetails'] ?? [] as $spec) {
            if (!empty($spec['required']) && !isset($answeredMain[$spec['questionId']])) {
                $errors[] = "main contact: missing required \"{$spec['label']}\" (questionId={$spec['questionId']})";
            }
        }

        foreach ($q['activityBookings'] ?? [] as $abq) {
            $bookingId = (int) $abq['bookingId'];
            $entry     = $this->answers['activityBookings'][$bookingId] ?? null;
            $answeredAct = $entry ? $this->indexAnswers($entry['answers']) : [];

            foreach ($abq['questions'] ?? [] as $spec) {
                if (!empty($spec['required']) && !isset($answeredAct[$spec['questionId']])) {
                    $errors[] = "activity {$abq['activityId']}: missing required \"{$spec['label']}\" (questionId={$spec['questionId']})";
                }
            }

            $passengerSpecs = $abq['passengers'] ?? [];
            $passengerAnswers = $entry['passengers'] ?? [];
            // Pair each spec with first unconsumed answer of same pricingCategoryId.
            foreach ($passengerSpecs as $i => $pq) {
                $passengerQ = $pq['questions'] ?? $pq['passengerDetails'] ?? [];
                $requiredIds = [];
                foreach ($passengerQ as $sp) {
                    if (!empty($sp['required'])) { $requiredIds[] = $sp['questionId']; }
                }
                if (empty($requiredIds)) { continue; }

                $match = null;
                foreach ($passengerAnswers as $idx => $pa) {
                    if (($pa['pricingCategoryId'] ?? null) == ($pq['pricingCategoryId'] ?? null)) {
                        $match = $pa; unset($passengerAnswers[$idx]); break;
                    }
                }
                $answered = $match ? $this->indexAnswers($match['passengerDetails'] ?? []) : [];
                foreach ($requiredIds as $rid) {
                    if (!isset($answered[$rid])) {
                        $errors[] = "activity {$abq['activityId']} passenger#{$i}: missing required questionId=$rid";
                    }
                }
            }
        }

        if (!empty($errors)) {
            throw new RuntimeException("Answer validation failed:\n  - " . implode("\n  - ", $errors));
        }
    }

    private function indexAnswers(array $answerArr): array
    {
        $out = [];
        foreach ($answerArr as $a) {
            if (!empty($a['questionId']) && isset($a['values']) && $a['values'] !== []) {
                $out[$a['questionId']] = $a['values'];
            }
        }
        return $out;
    }
}

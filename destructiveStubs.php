<?php
/**
 * Writes documentation stubs for every endpoint that would CREATE or MUTATE a real
 * booking on production. These are not invoked. Each stub captures method, path,
 * example request body, and the expected response shape.
 */

declare(strict_types=1);

$outDir = __DIR__ . '/apiCalls';
@mkdir($outDir, 0775, true);

function writeStub(string $outDir, int $n, string $slug, string $title, array $meta, $reqExample, $respExample, string $note): void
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
        $L[] = "**Path / query params (example):**";
        $L[] = '';
        $L[] = '```json';
        $L[] = json_encode($meta['params'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        $L[] = '```';
    }
    if ($reqExample !== null) {
        $L[] = "**Request body (example):**";
        $L[] = '';
        $L[] = '```json';
        $L[] = is_string($reqExample) ? $reqExample : json_encode($reqExample, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        $L[] = '```';
    }
    if ($respExample !== null) {
        $L[] = "**Expected response (shape):**";
        $L[] = '';
        $L[] = '```json';
        $L[] = is_string($respExample) ? $respExample : json_encode($respExample, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        $L[] = '```';
    }
    $L[] = '';
    $L[] = "**Status:** STUB — not invoked against production.";
    $L[] = '';
    $L[] = "> $note";
    $L[] = '';
    file_put_contents($path, implode("\n", $L) . "\n");
}

$bookingDetailsExample = [
    'bookingId'         => 123456789,
    'confirmationCode'  => 'WC-A1B2C3',
    'status'            => 'CONFIRMED',
    'currency'          => 'USD',
    'totalPrice'        => 190,
    'totalPaid'         => 190,
    'totalDue'          => 0,
    'customer'          => ['firstName' => 'Jane', 'lastName' => 'Doe', 'email' => 'jane@example.com'],
    'activityBookings'  => [[
        'id' => 130778375, 'productConfirmationCode' => 'HIG-T130778375',
        'status' => 'CONFIRMED',
    ]],
];

$checkoutResponseExample = [
    'booking'         => $bookingDetailsExample,
    'bookingHash'     => 'abc123...',
    'redirectRequest' => null,
    'travelDocuments' => null,
];

// ---------- /checkout.json/submit ----------
writeStub($outDir, 49, 'checkout-submit', 'Submit checkout',
    [
        'method'  => 'POST',
        'path'    => '/checkout.json/submit',
        'summary' => 'Final cart-flow step. Creates a real booking and triggers payment / external-payment record.',
        'params'  => ['lang' => 'EN'],
    ],
    [
        'checkoutOption'   => 'CUSTOMER_FULL_PAYMENT',
        'paymentMethod'    => 'RESERVE_FOR_EXTERNAL_PAYMENT',
        'source'           => 'SHOPPING_CART',
        'shoppingCart'     => [
            'uuid'                     => 'wc-80d55fa9...',
            'externalBookingReference' => 'WCITIES-1747200500',
            'bookingAnswers'           => [
                'mainContactDetails' => [
                    ['questionId' => 'firstName',   'values' => ['Jane']],
                    ['questionId' => 'lastName',    'values' => ['Doe']],
                    ['questionId' => 'email',       'values' => ['jane@example.com']],
                    ['questionId' => 'phoneNumber', 'values' => ['+1-555-0100']],
                ],
                'activityBookings'   => [[
                    'bookingId'     => 130778375,
                    'answers'       => [],
                    'passengers'    => [
                        ['bookingId' => 335206664, 'pricingCategoryId' => 291078, 'passengerDetails' => [], 'answers' => [], 'extras' => []],
                        ['bookingId' => 335206665, 'pricingCategoryId' => 291078, 'passengerDetails' => [], 'answers' => [], 'extras' => []],
                    ],
                    'pickupAnswers'  => [],
                    'dropoffAnswers' => [],
                ]],
            ],
        ],
        'amount'                          => 190,
        'currency'                        => 'USD',
        'transactionDetails'              => [
            'transactionId'     => 'pi_3OabC2...',
            'transactionStatus' => 'AUTHORISED',
            'paidAmount'        => 190,
            'currency'          => 'USD',
        ],
        'sendNotificationToMainContact'   => true,
        'showPricesInNotification'        => true,
    ],
    $checkoutResponseExample,
    'Would create a real RESERVED/CONFIRMED booking on our live channel and trigger a customer email. Not invoked. Use `bookFlow.php --submit` to actually exercise this when you are ready.'
);

// ---------- /booking.json/activity-booking/reserve-and-confirm ----------
writeStub($outDir, 50, 'booking-activity-reserve-and-confirm', 'Reserve and confirm activity (direct, no cart)',
    [
        'method'  => 'POST',
        'path'    => '/booking.json/activity-booking/reserve-and-confirm',
        'summary' => 'One-shot single-product booking that bypasses the cart entirely.',
    ],
    [
        'activityRequest' => [
            'activityId'  => 120538,
            'startTimeId' => 238009,
            'date'        => '2026-05-15',
            'rateId'      => 1251952,
            'pickup'      => false,
            'dropoff'     => false,
            'extras'      => [],
            'pricingCategoryBookings' => [
                ['pricingCategoryId' => 291078, 'extras' => []],
                ['pricingCategoryId' => 291078, 'extras' => []],
            ],
        ],
        'customer' => [
            'firstName'   => 'Jane',
            'lastName'    => 'Doe',
            'email'       => 'jane@example.com',
            'phoneNumber' => '+1-555-0100',
            'nationality' => 'US',
            'language'    => 'EN',
        ],
        'paymentOption'            => 'CUSTOMER_FULL_PAYMENT',
        'sendCustomerNotification' => true,
        'externalBookingReference' => 'WCITIES-1747200500',
        'note'                     => 'From wcities portal',
    ],
    $bookingDetailsExample,
    'Would create a real CONFIRMED booking. Not invoked.'
);

// ---------- /booking.json/route-booking/reserve-and-confirm ----------
writeStub($outDir, 51, 'booking-route-reserve-and-confirm', 'Reserve and confirm route booking',
    [
        'method'  => 'POST',
        'path'    => '/booking.json/route-booking/reserve-and-confirm',
        'summary' => 'Direct single-product transport booking.',
    ],
    [
        'routeRequest' => [
            'departureDate' => '2026-05-20',
            'pathSegments'  => [['routeId' => 1234, 'legs' => [['routeId' => 1234, 'scheduleId' => 567, 'departureFlight' => '08:00']]]],
        ],
        'customer' => ['firstName' => 'Jane', 'lastName' => 'Doe', 'email' => 'jane@example.com'],
        'paymentOption' => 'CUSTOMER_FULL_PAYMENT',
    ],
    $bookingDetailsExample,
    'No transport routes on this account; not invoked.'
);

// ---------- /booking.json/accommodation-booking/reserve-and-confirm ----------
writeStub($outDir, 52, 'booking-accommodation-reserve-and-confirm', 'Reserve and confirm accommodation',
    [
        'method'  => 'POST',
        'path'    => '/booking.json/accommodation-booking/reserve-and-confirm',
        'summary' => 'Direct single-product hotel/lodging booking.',
    ],
    [
        'accommodationRequest' => [
            'accommodationId' => 999,
            'startDate'       => '2026-05-15',
            'endDate'         => '2026-05-17',
            'rooms'           => [['roomId' => 1, 'rateId' => 2, 'adults' => 2, 'children' => []]],
        ],
        'customer' => ['firstName' => 'Jane', 'lastName' => 'Doe', 'email' => 'jane@example.com'],
        'paymentOption' => 'CUSTOMER_FULL_PAYMENT',
    ],
    $bookingDetailsExample,
    'No accommodation products on this account; not invoked.'
);

// ---------- /booking.json/guest/{sessionId}/reserve ----------
writeStub($outDir, 53, 'booking-guest-reserve', 'Reserve all items in a session cart',
    [
        'method'  => 'POST',
        'path'    => '/booking.json/guest/{sessionId}/reserve',
        'summary' => 'Soft-hold every line in the cart (2-phase flow). Returns a BookingDetailsDto in RESERVED state.',
        'params'  => ['sessionId' => '{your-session-id}', 'currency' => 'USD'],
    ],
    [
        'answers' => [
            'bookingAnswers' => [
                'mainContactDetails' => [
                    ['questionId' => 'firstName',   'values' => ['Jane']],
                    ['questionId' => 'lastName',    'values' => ['Doe']],
                    ['questionId' => 'email',       'values' => ['jane@example.com']],
                    ['questionId' => 'phoneNumber', 'values' => ['+1-555-0100']],
                ],
                'activityBookings' => [/* …same structure as /checkout.json/submit… */],
            ],
        ],
        'createPaymentsAutomatically' => false,
        'deposit'                     => false,
    ],
    array_merge($bookingDetailsExample, ['status' => 'RESERVED', 'totalPaid' => 0, 'totalDue' => 190]),
    'Holds the slot; payment can be taken next via /checkout.json/confirm-reserved or /booking.json/{code}/confirm. Not invoked here.'
);

// ---------- /booking.json/{confirmationCode}/confirm ----------
writeStub($outDir, 54, 'booking-confirm', 'Confirm a reserved booking',
    [
        'method'  => 'GET',
        'path'    => '/booking.json/{confirmationCode}/confirm',
        'summary' => 'Move a RESERVED booking to CONFIRMED.',
        'params'  => ['confirmationCode' => 'WC-A1B2C3'],
    ],
    null,
    array_merge($bookingDetailsExample, ['status' => 'CONFIRMED']),
    'Not invoked (no reserved booking to confirm).'
);

// ---------- /checkout.json/confirm-reserved/{code} ----------
writeStub($outDir, 55, 'checkout-confirm-reserved', 'Confirm a reserved checkout (with payment details)',
    [
        'method'  => 'POST',
        'path'    => '/checkout.json/confirm-reserved/{code}',
        'summary' => 'After taking payment externally, post the transaction so Bokun moves the booking from RESERVED to CONFIRMED.',
        'params'  => ['code' => 'WC-A1B2C3'],
    ],
    [
        'transactionDetails' => [
            'transactionId'     => 'pi_3OabC2...',
            'transactionStatus' => 'AUTHORISED',
            'paidAmount'        => 190,
            'currency'          => 'USD',
        ],
        'amount'                        => 190,
        'currency'                      => 'USD',
        'sendNotificationToMainContact' => true,
        'showPricesInNotification'      => true,
        'externalBookingReference'      => 'WCITIES-1747200500',
    ],
    $checkoutResponseExample,
    'Not invoked.'
);

// ---------- /booking.json/{confirmationCode}/abort-reserved ----------
writeStub($outDir, 56, 'booking-abort-reserved', 'Abort a reserved booking',
    [
        'method'  => 'GET',
        'path'    => '/booking.json/{confirmationCode}/abort-reserved',
        'summary' => 'Drop a reservation (slot is released).',
        'params'  => ['confirmationCode' => 'WC-A1B2C3'],
    ],
    null, ['result' => 'aborted', 'confirmationCode' => 'WC-A1B2C3'],
    'Not invoked.'
);

// ---------- /booking.json/{confirmationCode}/move-back-to-cart/session/{sessionId} ----------
writeStub($outDir, 57, 'booking-move-back-to-cart', 'Move reserved booking back to cart',
    [
        'method'  => 'GET',
        'path'    => '/booking.json/{confirmationCode}/move-back-to-cart/session/{sessionId}',
        'summary' => 'Reverse a RESERVED booking back into a cart session.',
        'params'  => ['confirmationCode' => 'WC-A1B2C3', 'sessionId' => '{your-session-id}'],
    ],
    null, ['/* ShoppingCart payload */'],
    'Not invoked.'
);

// ---------- /booking.json/{confirmationCode}/payment-error ----------
writeStub($outDir, 58, 'booking-payment-error', 'Report a payment error on a booking',
    [
        'method'  => 'GET',
        'path'    => '/booking.json/{confirmationCode}/payment-error',
        'summary' => 'Inform Bokun that the payment failed for this confirmation code (so internal state reflects it).',
        'params'  => ['confirmationCode' => 'WC-A1B2C3'],
    ],
    null, ['result' => 'recorded'],
    'Not invoked.'
);

// ---------- /booking.json/cancel-booking/{confirmationCode} ----------
writeStub($outDir, 59, 'booking-cancel', 'Cancel a whole booking',
    [
        'method'  => 'GET',
        'path'    => '/booking.json/cancel-booking/{confirmationCode}',
        'summary' => 'Cancel every product line on the booking. Applies cancellationPolicy penalty.',
        'params'  => ['confirmationCode' => 'WC-A1B2C3'],
    ],
    null, array_merge($bookingDetailsExample, ['status' => 'CANCELLED']),
    'Not invoked. Penalty amount depends on rate.cancellationPolicy.'
);

// ---------- /booking.json/cancel-product-booking/{productConfirmationCode} ----------
writeStub($outDir, 60, 'booking-cancel-product', 'Cancel one product line on a booking',
    [
        'method'  => 'GET',
        'path'    => '/booking.json/cancel-product-booking/{productConfirmationCode}',
        'summary' => 'Cancel a single activity/route/accommodation line within a multi-product booking.',
        'params'  => ['productConfirmationCode' => 'HIG-T130778375'],
    ],
    null, array_merge($bookingDetailsExample, ['status' => 'CONFIRMED']),
    'Not invoked.'
);

// ---------- /booking.json/edit ----------
writeStub($outDir, 61, 'booking-edit', 'Edit a confirmed booking',
    [
        'method'  => 'POST',
        'path'    => '/booking.json/edit',
        'summary' => 'Modify a confirmed booking (date, pax, etc.). Payload mirrors BookingRequest with the bookingId.',
    ],
    [
        'bookingId'         => 123456789,
        'activityBookings'  => [/* updated ActivityBookingRequest entries with their original bookingId */],
        'mainContactDetails'=> [],
    ],
    $bookingDetailsExample,
    'Not invoked.'
);

// ---------- /booking.json/activity-booking/{confirmationCode}/customer-status/{status} ----------
writeStub($outDir, 62, 'booking-activity-customer-status', 'Set activity-booking customer status (ARRIVED / NO_SHOW)',
    [
        'method'  => 'GET',
        'path'    => '/booking.json/activity-booking/{confirmationCode}/customer-status/{status}',
        'summary' => 'Mark a passenger as arrived or no-show. Used by operators on check-in.',
        'params'  => ['confirmationCode' => 'HIG-T130778375', 'status' => 'ARRIVED'],
    ],
    null, ['/* ActivityBookingDetailsDto with updated status */'],
    'Not invoked.'
);

// ---------- /booking.json/accommodation-booking/{confirmationCode}/customer-status/{status} ----------
writeStub($outDir, 63, 'booking-accommodation-customer-status', 'Set accommodation-booking customer status',
    [
        'method'  => 'GET',
        'path'    => '/booking.json/accommodation-booking/{confirmationCode}/customer-status/{status}',
        'summary' => 'Same as #62 but for accommodation product bookings.',
        'params'  => ['confirmationCode' => 'ACC-1234', 'status' => 'ARRIVED'],
    ],
    null, ['/* AccommodationBookingDetailsDto */'],
    'Not invoked.'
);

// ---------- /booking.json/route-booking/{confirmationCode}/customer-status/{status} ----------
writeStub($outDir, 64, 'booking-route-customer-status', 'Set route-booking customer status',
    [
        'method'  => 'GET',
        'path'    => '/booking.json/route-booking/{confirmationCode}/customer-status/{status}',
        'summary' => 'Same as #62 but for transport route bookings.',
        'params'  => ['confirmationCode' => 'RT-1234', 'status' => 'NO_SHOW'],
    ],
    null, ['/* RouteBookingDetailsDto */'],
    'Not invoked.'
);

// ---------- /booking.json/accommodation-booking/{id} ----------
writeStub($outDir, 65, 'booking-accommodation-by-id', 'Accommodation booking detail',
    [
        'method'  => 'GET',
        'path'    => '/booking.json/accommodation-booking/{id}',
        'summary' => 'Look up one AccommodationBookingDetailsDto by id or productConfirmationCode.',
        'params'  => ['id' => 'ACC-1234'],
    ],
    null, ['/* AccommodationBookingDetailsDto */'],
    'No accommodation bookings on this account; not invoked.'
);

// ---------- /booking.json/route-booking/{id} ----------
writeStub($outDir, 66, 'booking-route-by-id', 'Route booking detail',
    [
        'method'  => 'GET',
        'path'    => '/booking.json/route-booking/{id}',
        'summary' => 'Look up one RouteBookingDetailsDto by id or productConfirmationCode.',
        'params'  => ['id' => 'RT-1234'],
    ],
    null, ['/* RouteBookingDetailsDto */'],
    'No route bookings on this account; not invoked.'
);

// ---------- /booking.json/booking/{confirmationCode} ----------
writeStub($outDir, 67, 'booking-by-confirmation-code', 'Booking detail by confirmation code',
    [
        'method'  => 'GET',
        'path'    => '/booking.json/booking/{confirmationCode}',
        'summary' => 'Full BookingDetailsDto for a confirmed/reserved booking.',
        'params'  => ['confirmationCode' => 'WC-A1B2C3'],
    ],
    null, $bookingDetailsExample,
    'Not invoked — no real booking confirmationCode available without first calling /checkout.json/submit.'
);

// ---------- /booking.json/{id}/summary ----------
writeStub($outDir, 68, 'booking-summary', 'Booking summary',
    [
        'method'  => 'GET',
        'path'    => '/booking.json/{id}/summary',
        'summary' => 'Lightweight booking summary by id.',
        'params'  => ['id' => 123456789],
    ],
    null, ['confirmationCode' => 'WC-A1B2C3', 'status' => 'CONFIRMED', 'totalPrice' => 190],
    'Not invoked.'
);

// ---------- /booking.json/activity-booking/{productConfirmationCode}/ticket ----------
writeStub($outDir, 69, 'booking-activity-ticket', 'Activity booking ticket',
    [
        'method'  => 'GET',
        'path'    => '/booking.json/activity-booking/{productConfirmationCode}/ticket',
        'summary' => 'Returns the ticket file (PDF / image with QR) for the product booking.',
        'params'  => ['productConfirmationCode' => 'HIG-T130778375'],
    ],
    null, ['<binary PDF>'],
    'Not invoked — requires a CONFIRMED booking.'
);

// ---------- /booking.json/accommodation-booking/{productConfirmationCode}/ticket ----------
writeStub($outDir, 70, 'booking-accommodation-ticket', 'Accommodation booking ticket',
    [
        'method'  => 'GET',
        'path'    => '/booking.json/accommodation-booking/{productConfirmationCode}/ticket',
        'summary' => 'Returns voucher for an accommodation product booking.',
        'params'  => ['productConfirmationCode' => 'ACC-1234'],
    ],
    null, ['<binary PDF>'],
    'Not invoked.'
);

// ---------- /booking.json/transport-booking/{productConfirmationCode}/ticket ----------
writeStub($outDir, 71, 'booking-transport-ticket', 'Transport booking ticket',
    [
        'method'  => 'GET',
        'path'    => '/booking.json/transport-booking/{productConfirmationCode}/ticket',
        'summary' => 'Returns ticket for a transport product booking.',
        'params'  => ['productConfirmationCode' => 'RT-1234'],
    ],
    null, ['<binary PDF>'],
    'Not invoked.'
);

// ---------- /question.json/booking/{bookingId} ----------
writeStub($outDir, 72, 'question-booking', 'Questions for a confirmed booking',
    [
        'method'  => 'GET',
        'path'    => '/question.json/booking/{bookingId}',
        'summary' => 'Question specifications for an existing booking (vs the cart variant in #39).',
        'params'  => ['bookingId' => 123456789],
    ],
    null, ['/* BookingQuestionsDto */'],
    'Not invoked — requires a real bookingId.'
);

// ---------- Shopping cart accommodation / route adds ----------
writeStub($outDir, 73, 'shopping-cart-add-accommodation', 'Add accommodation booking to cart',
    [
        'method'  => 'POST',
        'path'    => '/shopping-cart.json/session/{sessionId}/accommodation',
        'summary' => 'Add an AccommodationBookingRequest to the cart.',
    ],
    [
        'accommodationId' => 999,
        'startDate'       => '2026-05-15',
        'endDate'         => '2026-05-17',
        'rooms'           => [['roomId' => 1, 'rateId' => 2, 'adults' => 2, 'children' => []]],
    ],
    ['/* ShoppingCart */'],
    'No accommodation products on this account; not invoked.'
);

writeStub($outDir, 74, 'shopping-cart-add-route', 'Add route booking to cart',
    [
        'method'  => 'POST',
        'path'    => '/shopping-cart.json/session/{sessionId}/route',
        'summary' => 'Add a TransportBookingRequest to the cart.',
    ],
    [
        'departureDate' => '2026-05-20',
        'pathSegments'  => [['routeId' => 1234, 'legs' => [['scheduleId' => 567]]]],
        'passengers'    => [['pricingCategoryId' => 1, 'count' => 2]],
    ],
    ['/* ShoppingCart */'],
    'No transport routes; not invoked.'
);

writeStub($outDir, 75, 'shopping-cart-remove-accommodation', 'Remove accommodation from cart',
    [
        'method'  => 'GET',
        'path'    => '/shopping-cart.json/session/{sessionId}/remove-accommodation/{accommodationBookingId}',
        'summary' => 'Remove one accommodation line from cart.',
        'params'  => ['sessionId' => '{your-session-id}', 'accommodationBookingId' => 0],
    ],
    null, ['/* ShoppingCart */'],
    'Not invoked.'
);

writeStub($outDir, 76, 'shopping-cart-remove-route', 'Remove route from cart',
    [
        'method'  => 'GET',
        'path'    => '/shopping-cart.json/session/{sessionId}/remove-route/{routeBookingId}',
        'summary' => 'Remove one transport route line from cart.',
        'params'  => ['sessionId' => '{your-session-id}', 'routeBookingId' => 0],
    ],
    null, ['/* ShoppingCart */'],
    'Not invoked.'
);

writeStub($outDir, 77, 'shopping-cart-remove-room', 'Remove room from accommodation booking',
    [
        'method'  => 'GET',
        'path'    => '/shopping-cart.json/session/{sessionId}/remove-room/{roomBookingId}',
        'summary' => 'Remove one room from an accommodation line in the cart.',
        'params'  => ['sessionId' => '{your-session-id}', 'roomBookingId' => 0],
    ],
    null, ['/* ShoppingCart */'],
    'Not invoked.'
);

writeStub($outDir, 78, 'shopping-cart-remove-extra', 'Remove extra from booking line',
    [
        'method'  => 'GET',
        'path'    => '/shopping-cart.json/session/{sessionId}/remove-extra/{bType}/{bId}/{eId}',
        'summary' => 'Remove an "extra" (add-on) from a booking line. bType is the product type (activity/accommodation/route).',
        'params'  => ['sessionId' => '{your-session-id}', 'bType' => 'activity', 'bId' => 0, 'eId' => 0],
    ],
    null, ['/* ShoppingCart */'],
    'Not invoked.'
);

echo "Wrote 30 destructive stubs (#49..#78).\n";

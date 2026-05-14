# Bokun Cart-Based Booking Flow

Step-by-step walkthrough for the full cart booking flow on Bokun REST v1. Every step here was verified live against `api.bokun.io` with the account in this repo.

> **Scope.** This doc only covers the cart flow (multi-product carts, full checkout with answers). For the simpler one-shot "reserve and confirm" flow that skips the cart, see `INTEGRATION.md §8.2`.

Companion code:

- `BokunClient.php` — HMAC-signed transport
- `CartBookingFlow.php` — reusable flow class implementing every step below
- `bookFlow.php` — runnable driver; `--submit` to actually create a booking

---

## 1. Flow at a glance

```
┌─────────────┐   ┌──────────────────────┐   ┌────────────────────┐
│  YOUR SITE  │   │   YOUR PHP BACKEND   │   │      BOKUN         │
└─────────────┘   └──────────────────────┘   └────────────────────┘
   pick activity                                          
   → POST /tour/add  ───────────►  generate sessionId
                                   POST /shopping-cart.json/.../activity ──►  add item, returns ShoppingCart
                                   ◄────────────────────────────────────────
   review cart  ◄──────────────── return cart summary
                                   
   pick date/time, qty                                    
   → POST /book                ─►  GET  /question.json/shopping-cart/...    ──► QuestionSpec[]
                                   GET  /checkout.json/options/shopping-cart ──► CheckoutOption[]
                                   ◄────────────────────────────────────────
   render contact + per-pax form ◄ return question specs + price
                                   
   fill form, hit "Pay"
   → POST /pay                  ─►  charge card via your PSP
                                   POST /checkout.json/submit              ──► CheckoutResponse
                                       (with bookingAnswers + txn details)     (booking confirmed)
                                   ◄────────────────────────────────────────
   show confirmation page  ◄────── return confirmationCode + receipt
                                   
                                   (later) GET /booking.json/activity-booking/
                                                  {productConfirmationCode}/ticket  ──► PDF/QR
```

State a session can be in:

| State | Source | Meaning |
|---|---|---|
| `CART` | `cart.activityBookings[].bookingStatus` | Lines added, no charge made yet |
| `RESERVED` | `booking.status` | Slot is held; payment pending |
| `CONFIRMED` | `booking.status` | Paid + locked in |
| `CANCELLED` | `booking.status` | Cancelled by customer/operator |

---

## 2. Session id

A "session" is just an opaque string you generate and reuse for the duration of the customer's checkout. Bokun lazily creates a `ShoppingCart` the first time you hit any `/shopping-cart.json/session/{sessionId}/...` route. Pick anything URL-safe and unique per customer-cart:

```php
$sessionId = 'wc-' . bin2hex(random_bytes(12));   // e.g. wc-80d55fa9fb9f944380883f93
```

Persist this in the customer's session cookie. The same string is the cart key everywhere downstream — `/question.json/shopping-cart/{sessionId}`, `/checkout.json/options/shopping-cart/{sessionId}`, etc.

A freshly created cart looks like:

```json
{
  "sessionId": "wc-80d55fa9...",
  "sellerId": "139390",
  "size": 0,
  "totalPrice": 0,
  "singleAllowedCurrency": "USD",
  "activityBookings": [],
  "accommodationBookings": [],
  "routeBookings": [],
  "customerInvoice": { "totalAsMoney": { "amount": 0, "currency": "USD" }, ... }
}
```

Note `singleAllowedCurrency` — once a vendor's product is added, the whole cart is locked to that currency.

---

## 3. Step 1 — Add an activity to the cart

**Endpoint:** `POST /shopping-cart.json/session/{sessionId}/activity?lang=EN&currency=USD`

**Body (`ActivityBookingRequestDto`):**

```json
{
  "activityId": 120538,
  "startTimeId": 238009,
  "date": "2026-05-15",
  "rateId": 1251952,
  "pickup": false,
  "dropoff": false,
  "extras": [],
  "pricingCategoryBookings": [
    { "pricingCategoryId": 291078, "extras": [] },
    { "pricingCategoryId": 291078, "extras": [] }
  ]
}
```

Field notes:

- `startTimeId` and `rateId` come from `ActivityAvailabilityDto` (call `/activity.json/{id}/upcoming-availabilities/{max}` or `/activity.json/{id}/availabilities`).
- `date` is `YYYY-MM-DD` for the chosen departure.
- `pricingCategoryBookings` has **one entry per passenger**. Two adults = two entries both with the Adult pricing category id (`291078`). For a mixed group it's `[adult, adult, child]`.
- Set `pickup: true` and either `pickupPlaceId` or `pickupPlaceDescription` when the rate supports/requires pickup. Get valid places from `/activity.json/{id}/pickup-places`.
- `extras` per passenger is a list of `ExtraBookingRequestDto` (id + quantity + answers).

**Response (`ShoppingCart`):** important fields:

```json
{
  "sessionId": "wc-80d55fa9...",
  "size": 1,
  "totalPrice": 190,
  "totalPriceInInvoiceCurrency": 190,
  "singleAllowedCurrency": "USD",
  "activityBookings": [
    {
      "id": 130778375,                          // ← activityBookingId (use this to remove + answer)
      "productConfirmationCode": "HIG-T130778375",
      "bookingStatus": "CART",
      "totalPrice": 190,
      "date": 1778803200000,
      "activity": { "id": 120538, "title": "...", "keyPhoto": { ... } },
      "rate": { "id": 1251952, "title": "KAYAK & SNORKEL AT THE ARCH" },
      "startTime": { "id": 238009, "hour": 9, "minute": 0, "duration": 3 }
    }
  ],
  "customerInvoice": { "totalAsMoney": { "amount": 190, "currency": "USD" }, ... }
}
```

Capture `activityBookings[].id` (= the cart-item / activityBookingId). You'll need it for:
- removal (`/shopping-cart.json/session/{sessionId}/remove-activity/{activityBookingId}`)
- attaching per-product answers (`bookingAnswers.activityBookings[].bookingId`)

**Common errors:**

| HTTP | `reason` | Meaning |
|---|---|---|
| 400 | `NO_PRICE_FOUND` | The chosen `pricingCategoryId` × `rateId` combination has no configured price. Pick a different rate or category. |
| 400 | `SOLD_OUT` | The slot lost capacity between availability fetch and add. Re-fetch availability and retry. |
| 400 | `INVALID_DATE` | The `date` doesn't match the `startTimeId`'s recurrence. |
| 404 | — | Bad activityId or startTimeId. |

**PHP:**

```php
$flow = new CartBookingFlow($client, 'EN', 'USD');
$flow->startSession();
$cart = $flow->addActivity(
    120538,          // activityId
    238009,          // startTimeId
    '2026-05-15',    // date
    1251952,         // rateId
    [291078, 291078] // two adults
);
$activityBookingId = $cart['activityBookings'][0]['id'];
```

To add multiple products, call `addActivity()` again with different ids — each one appends a new entry to `activityBookings[]`.

---

## 4. Step 2 — (Optional) Promo code / gift card / affiliate

```
GET /cart.json/{sessionId}/apply-promo-code/{promoCode}     → ShoppingCart (with discount applied)
GET /cart.json/{sessionId}/remove-promo-code                → ShoppingCart
GET /cart.json/{sessionId}/apply-gift-card/{giftCardCode}   → ShoppingCart
GET /cart.json/{sessionId}/track-affiliate/{affiliateCode}  → ShoppingCart
```

These mutate the cart. Re-render the customer's order summary from the returned cart payload.

---

## 5. Step 3 — Fetch booking questions

**Endpoint:** `GET /question.json/shopping-cart/{sessionId}?lang=EN`

Returns a `BookingQuestionsDto` describing every field the customer must fill. The shape, captured live:

```json
{
  "mainContactDetails": [
    { "questionId": "firstName",   "label": "First name", "dataType": "SHORT_TEXT", "required": true },
    { "questionId": "lastName",    "label": "Last name",  "dataType": "SHORT_TEXT", "required": true },
    { "questionId": "email",       "label": "Your email address", "dataType": "SHORT_TEXT", "dataFormat": "EMAIL_ADDRESS", "required": true },
    { "questionId": "phoneNumber", "label": "Phone number", "dataType": "SHORT_TEXT", "dataFormat": "PHONE_NUMBER", "required": true },
    { "questionId": "subscribeToMailingList", "label": "Email me with news and offers", "dataType": "CHECKBOX_TOGGLE", "required": false }
  ],
  "activityBookings": [
    {
      "bookingId": 130778375,                  // ← matches cart.activityBookings[].id
      "activityId": 120538,
      "activityTitle": "Los Cabos Arch and Playa del Amor Tour by Glass Bottom Kayak",
      "questions": [                            // activity-level (one per booking)
        {
          "questionId": "988900",
          "label": "Could you please let us know your hotel if you need a pick up...",
          "dataType": "SHORT_TEXT",
          "required": false
        }
      ],
      "passengers": [                           // one entry per pricingCategoryBookings line
        {
          "bookingId": 335206664,               // ← passengerBookingId (per-passenger answers go here)
          "pricingCategoryId": 291078,
          "pricingCategoryTitle": "Adult (6 - 70)",
          "pricingCategoryType": "ADULT",
          "passengerDetails": [],               // per-passenger fields (name/age/etc) — empty here
          "questions": []                       // per-passenger custom questions — empty here
        },
        { "bookingId": 335206665, "pricingCategoryId": 291078, ... }
      ]
    }
  ]
}
```

Render rules:

- **One form per `mainContactDetails` entry**, plus
- **One form per product** (`activityBookings[]`) for its `questions[]`, plus
- **One sub-form per `passengers[]` entry** for its `passengerDetails` and `questions`.

`dataType` drives input widget choice:

| dataType | Input |
|---|---|
| `SHORT_TEXT` | `<input type="text">` (use `dataFormat` to pick email/tel/etc.) |
| `LONG_TEXT` | `<textarea>` |
| `INT` / `DOUBLE` | numeric input |
| `BOOLEAN` / `CHECKBOX_TOGGLE` | checkbox |
| `DATE` / `DATE_AND_TIME` | date picker |
| `OPTIONS` | `<select>` (use `answerOptions[]`) |

`dataFormat` further constrains text: `EMAIL_ADDRESS`, `PHONE_NUMBER`, `COUNTRY`, `LANGUAGE`, `URL`, `PATTERN`, etc.

If `required: true` and the field is empty, **don't even try to submit** — the API will reject it.

---

## 6. Step 4 — Fetch checkout options

**Endpoint:** `GET /checkout.json/options/shopping-cart/{sessionId}`

Returns a `Checkout` with one or more allowed `CheckoutOption`s. For this account:

```json
{
  "options": [
    {
      "type": "CUSTOMER_FULL_PAYMENT",
      "label": "Full payment",
      "amount": 190,
      "currency": "USD",
      "formattedAmount": "$ 190.00",
      "partialPayment": false,
      "paymentMethods": { "allowedMethods": ["RESERVE_FOR_EXTERNAL_PAYMENT"] },
      "invoice": { /* full breakdown with line items, taxes, discounts */ }
    }
  ],
  "questions": { /* same shape as /question.json — duplicated for convenience */ }
}
```

What this tells you:

- `options[]` — the **checkout strategies** the seller allows for this cart. Possible values: `AGENT_AFFILIATE`, `AGENT_CUSTOMER`, `AGENT_RESELLER`, `CUSTOMER_FULL_PAYMENT`, `CUSTOMER_PARTIAL_PAYMENT`, `CUSTOMER_NO_PAYMENT`. **Pick the one that matches your business model.** For B2C resale you almost always want `CUSTOMER_FULL_PAYMENT`.
- `paymentMethods.allowedMethods` — what Bokun is willing to accept as the payment method on this option. Values: `CARD`, `CASH`, `VOUCHER`, `RESERVE_FOR_EXTERNAL_PAYMENT`.
  - **`RESERVE_FOR_EXTERNAL_PAYMENT`** means: *you* charge the customer (via Stripe/Braintree/etc.), then tell Bokun about the transaction. This is what's enabled on the test account.
  - **`CARD`** means: Bokun's connected card provider handles the charge. You pass card details/token in `cardPaymentProviderAnswers`.
- `invoice` is the authoritative price breakdown. Show this to the customer — taxes, discounts, line items are all itemized here.

---

## 7. Step 5 — Build answers

The submit payload needs **every required question answered** in the structure Bokun expects. Use these helpers:

```php
$flow->setMainContact([
    'firstName'   => 'Jane',
    'lastName'    => 'Doe',
    'email'       => 'jane@example.com',
    'phoneNumber' => '+1-555-0100',
    'subscribeToMailingList' => 'false',
]);

// Activity-level answers (one bag per cart line):
$flow->setActivityAnswers($activityBookingId, [
    '988900' => 'Hotel Riu, Cabo San Lucas, room 412',
]);

// Per-passenger answers (one call per passenger):
$flow->setPassengerAnswers(
    $activityBookingId,
    335206664,         // passenger.bookingId from /question.json
    291078,            // pricingCategoryId
    [/* questionId => value */]
);
$flow->setPassengerAnswers($activityBookingId, 335206665, 291078, []);

$flow->validateAnswers();   // throws if any required field is missing
```

Wire format (what the helpers build for you) — `BookingAnswersDto`:

```json
{
  "mainContactDetails": [
    { "questionId": "firstName",   "values": ["Jane"] },
    { "questionId": "lastName",    "values": ["Doe"] },
    { "questionId": "email",       "values": ["jane@example.com"] },
    { "questionId": "phoneNumber", "values": ["+1-555-0100"] }
  ],
  "activityBookings": [
    {
      "bookingId": 130778375,
      "answers": [ { "questionId": "988900", "values": ["Hotel Riu..."] } ],
      "passengers": [
        {
          "bookingId": 335206664,
          "pricingCategoryId": 291078,
          "passengerDetails": [],
          "answers": [],
          "extras": []
        },
        { "bookingId": 335206665, "pricingCategoryId": 291078, "passengerDetails": [], "answers": [], "extras": [] }
      ],
      "pickupAnswers": [],
      "dropoffAnswers": []
    }
  ]
}
```

Important match-ups:

- `mainContactDetails[].questionId` must equal `questions.mainContactDetails[].questionId` (these are stable strings like `firstName`).
- `activityBookings[].bookingId` must equal `cart.activityBookings[].id`.
- `passengers[].bookingId` must equal `questions.activityBookings[].passengers[].bookingId`.
- `passengers[].pricingCategoryId` must equal the category that passenger was added under.

---

## 8. Step 6 — Take payment (RESERVE_FOR_EXTERNAL_PAYMENT case)

Because the only allowed method on the test account is `RESERVE_FOR_EXTERNAL_PAYMENT`, the order looks like:

1. **Charge the customer with your own PSP** (Stripe / Braintree / Adyen / etc.).
2. Capture the resulting transaction id, status, amount, currency.
3. Pass it to Bokun as `transactionDetails` inside the `CheckoutRequest`.

```php
$txn = [
    'transactionId'     => 'pi_3OabC2...',       // PSP transaction id
    'transactionStatus' => 'AUTHORISED',         // or COMPLETED / CAPTURED
    'paidAmount'        => 190.00,
    'currency'          => 'USD',
];
```

For `CARD` (when the seller has a connected Bokun payment provider): you pass the tokenized card via `paymentToken` (`TokenCharge { token }`) or the raw card answers in `cardPaymentProviderAnswers`. The exact shape comes from `paymentMethods.cardProvider.questions[]` returned by checkout options.

For `CASH` / `VOUCHER`: agent flows, no PSP integration needed.

---

## 9. Step 7 — Submit checkout

**Endpoint:** `POST /checkout.json/submit?lang=EN`

**Body (`CheckoutRequest`):**

```json
{
  "checkoutOption": "CUSTOMER_FULL_PAYMENT",
  "paymentMethod":  "RESERVE_FOR_EXTERNAL_PAYMENT",
  "source":         "SHOPPING_CART",
  "shoppingCart": {
    "uuid":                     "wc-80d55fa9fb9f944380883f93",
    "externalBookingReference": "WCITIES-1747200500",
    "bookingAnswers":           { /* the BookingAnswersDto from §7 */ }
  },
  "amount":   190,
  "currency": "USD",
  "transactionDetails": {
    "transactionId":     "pi_3OabC2...",
    "transactionStatus": "AUTHORISED",
    "paidAmount":        190,
    "currency":          "USD"
  },
  "sendNotificationToMainContact": true,
  "showPricesInNotification":      true
}
```

**Response (`CheckoutResponse`):**

```json
{
  "booking": {
    "bookingId": 12345678,
    "confirmationCode": "WC-A1B2C3",
    "status": "CONFIRMED",
    "currency": "USD",
    "totalPrice": 190,
    "totalPaid": 190,
    "totalDue": 0,
    "customer": { "firstName": "Jane", "lastName": "Doe", "email": "..." },
    "activityBookings": [ { "productConfirmationCode": "HIG-T130778375", ... } ],
    "invoice": { /* final invoice */ }
  },
  "bookingHash": "...",
  "redirectRequest": null,
  "travelDocuments": { /* ticket PDFs/QR if generated */ }
}
```

Persist locally:

- `booking.confirmationCode` → primary key for the booking on Bokun's side
- `booking.activityBookings[].productConfirmationCode` → handle for per-product cancellation + ticket retrieval
- `booking.totalPrice` and `currency` → cross-check vs. your PSP charge
- Your own `externalBookingReference` → joins back to your order id

```php
$resp = $flow->submitCheckout([
    'externalBookingReference' => 'WCITIES-' . $orderId,
    'transactionDetails'       => $txn,
]);
$code = $resp['booking']['confirmationCode'];
```

---

## 10. Step 8 — Alternative: 2-phase reserve + confirm

If you need to **hold the slot before charging** (so the customer's seat is locked while they fill in card details), use the 2-phase path:

```
POST /booking.json/guest/{sessionId}/reserve     → BookingDetailsDto (status=RESERVED)
   body: BookingReservationRequestDto { answers, paymentInfo? }

[charge customer with PSP]

POST /checkout.json/confirm-reserved/{confirmationCode}   → CheckoutResponse (status=CONFIRMED)
   body: BookingConfirmation { transactionDetails, amount, currency, ... }
```

If the customer abandons:

```
GET /booking.json/{confirmationCode}/abort-reserved                     → drops the reservation
GET /booking.json/{confirmationCode}/move-back-to-cart/session/{sid}    → puts items back in cart
```

`CartBookingFlow::confirmReservedExternalPayment(array $txn, ?string $externalRef)` wraps the confirm-reserved call.

Pick this path when:
- you want a "soft hold" while customer enters payment
- your PSP flow is async (3DS challenges, redirects) and might fail
- you need to retry a failed payment without re-checking availability

The single-shot `/checkout.json/submit` path is simpler if your PSP charge is synchronous.

---

## 11. Step 9 — Post-booking ops

```
GET  /booking.json/booking/{confirmationCode}                                   → BookingDetailsDto (full)
GET  /booking.json/activity-booking/{productConfirmationCode}                   → ActivityBookingDetailsDto
GET  /booking.json/activity-booking/{productConfirmationCode}/ticket            → ticket file (PDF/QR)
GET  /booking.json/cancel-booking/{confirmationCode}                            → cancels everything
GET  /booking.json/cancel-product-booking/{productConfirmationCode}             → cancels one line
GET  /booking.json/activity-booking/{confirmationCode}/customer-status/ARRIVED  → check-in
GET  /booking.json/activity-booking/{confirmationCode}/customer-status/NO_SHOW  → mark no-show
POST /booking.json/edit                                                         → edit a booking
POST /booking.json/booking-search                                               → search bookings
```

Penalty rules from the rate's `cancellationPolicy` (returned in cart + booking detail) tell you the customer charge on cancellation:

```json
"cancellationPolicy": {
  "title": "Standard Viator policy",
  "policyType": "ADVANCED",
  "penaltyRules": [
    { "cutoffHours": 24,    "charge": 100, "chargeType": "PERCENTAGE", "percentage": 100 },
    { "cutoffHours": 24000, "charge": 0,   "chargeType": "PERCENTAGE", "percentage": 0   }
  ]
}
```

→ "Within 24h of departure: 100% penalty. Otherwise: 0%." Surface this on the product page and the cancellation confirmation page.

---

## 12. Error handling reference

| When | HTTP | What to do |
|---|---|---|
| Stale availability between page-view and add | 400 `SOLD_OUT` | Re-fetch `/activity.json/{id}/availabilities`, re-render |
| Bad price combo | 400 `NO_PRICE_FOUND` | Surface "this combination isn't available" — let user pick another rate/pax mix |
| Missing required answer | 400 | Highlight the missing field; `validateAnswers()` catches this client-side first |
| Signature mismatch | 401 | Bug in your signing. Verify the path you signed equals the path you sent (including query string), and the date is fresh UTC |
| Cart expired | 404 on cart | Start a new sessionId |
| PSP charged but Bokun submit failed | 5xx | **Don't lose the txn.** Persist `transactionId` against your order, retry `/checkout.json/submit` (idempotent within the cart lifetime). If still failing, refund via PSP and apologize. |
| Bokun confirmed but PSP charge failed | n/a | Call `/booking.json/{confirmationCode}/abort-reserved` (if reserved) or `/booking.json/cancel-booking/{confirmationCode}` (if confirmed) and refund |
| 429 | rate limited | Honour `Retry-After`, queue retries |

---

## 13. Running the included driver

```bash
# Dry run — exercises everything except the final submit.
BOKUN_ACCESS_KEY=... BOKUN_SECRET_KEY=... php bookFlow.php

# Same, but pick a specific activity id:
BOKUN_ACCESS_KEY=... BOKUN_SECRET_KEY=... php bookFlow.php 120539

# Actually submit (creates a real booking on Bokun!):
BOKUN_ACCESS_KEY=... BOKUN_SECRET_KEY=... php bookFlow.php --submit
```

Output from a successful dry-run against this account:

```text
Using activity 120538
Slot: date=2026-05-15 time=09:00 rate=1251952 adultPc=291078
[1] sessionId = wc-80d55fa9fb9f944380883f93
[2] added: activityBookingId=130778375 productConfirmation=HIG-T130778375 total=190 USD
[5] questions: main=5 products=1
[6] checkout options:
    - type=CUSTOMER_FULL_PAYMENT amount=190 USD methods=[RESERVE_FOR_EXTERNAL_PAYMENT]
[7] answers built + validated
[8] DRY RUN — pass --submit to actually call /checkout.json/submit.
```

---

## 14. Putting it in our backend

Suggested HTTP shape for the wrappers your frontend talks to:

| Frontend route | Backend does | Bokun calls |
|---|---|---|
| `POST /api/cart` | create sessionId, store in customer session | (none yet) |
| `POST /api/cart/items` `{activityId, startTimeId, date, rateId, passengers[]}` | `$flow->addActivity(...)` | `POST /shopping-cart.json/.../activity` |
| `DELETE /api/cart/items/{id}` | `$flow->removeActivity($id)` | `GET /shopping-cart.json/.../remove-activity/{id}` |
| `GET /api/cart` | `$flow->refreshCart()` + `fetchQuestions()` + `fetchCheckoutOptions()` | 3 GETs |
| `POST /api/cart/promo` | `$flow->applyPromoCode($code)` | `GET /cart.json/.../apply-promo-code/{code}` |
| `POST /api/checkout` `{contact, perBookingAnswers, perPassengerAnswers, paymentToken}` | (1) charge with PSP, (2) `$flow->submitCheckout(['transactionDetails'=>...])` | `POST /checkout.json/submit` |
| `GET /api/booking/{code}` | `$client->getBooking($code)` | `GET /booking.json/booking/{code}` |
| `GET /api/booking/{code}/ticket/{prodCode}` | `$client->getTicket($prodCode)` | `GET /booking.json/activity-booking/{prodCode}/ticket` |

Always store on your side: `sessionId`, `confirmationCode`, `productConfirmationCode`s, PSP `transactionId`, and a denormalized snapshot of `booking.totalPrice` + `currency` for reconciliation.

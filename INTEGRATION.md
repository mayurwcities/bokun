# Bokun REST v1 — Integration Guide

Target: ingest Bokun tours/activities (with photos) into our system and run a full booking flow end-to-end.

Source spec: <https://api-docs.bokun.dev/rest-v1.yaml> (OpenAPI 3.0)
Reference docs: <https://bokun.dev/booking-api-restful/vU6sCfxwYdJWd1QAcLt12i>
Interactive UI: <https://api-docs.bokun.dev/rest-v1>

This account has 40 active activities across 10 suppliers (verified live against `/activity.json/active-ids`).

---

## 1. Hosts

| Environment | Host |
|---|---|
| Production | `https://api.bokun.io` |
| Sandbox    | `https://api.bokuntest.com` |

Rate limit: **400 requests / minute / vendor**. Over-limit returns `HTTP 429` with `Retry-After` header — respect it.

## 2. Authentication (HMAC-SHA1)

Every request needs three signed headers:

| Header | Value |
|---|---|
| `X-Bokun-Date` | UTC, exactly `yyyy-MM-dd HH:mm:ss`. Drift > a few minutes = rejected. |
| `X-Bokun-AccessKey` | API access key. |
| `X-Bokun-Signature` | base64( HMAC-SHA1( secret, signString ) ) |

`signString = date + accessKey + METHOD_UPPER + pathWithQueryString`

> **Important:** the `path` portion is the request URI *including* query string, e.g. `/activity.json/search?lang=EN&currency=USD`. No scheme/host. Method is uppercased.

POST/PUT bodies must use `Content-Type: application/json;charset=UTF-8`.

PHP signing reference (see `BokunClient::sign`):

```php
$signString = $date . $accessKey . strtoupper($method) . $path;
$sig = base64_encode(hash_hmac('sha1', $signString, $secretKey, true));
```

## 3. Files in this repo

- `BokunClient.php` — PHP 7.3 HMAC-signed cURL client, with helpers for every endpoint covered below.
- `probe.php` — live smoke-test (active ids → search → activity detail → upcoming availabilities). Uses env vars for keys.
- `samples/` — JSON samples captured from production (see § 9).

Run a probe:

```bash
BOKUN_ACCESS_KEY=... BOKUN_SECRET_KEY=... php probe.php
# Sandbox:
BOKUN_HOST=api.bokuntest.com BOKUN_ACCESS_KEY=... BOKUN_SECRET_KEY=... php probe.php
```

---

## 4. Endpoint catalog (REST v1)

### 4.1 Catalog / discovery (tag `activity`)

| Verb | Path | Purpose |
|---|---|---|
| GET | `/activity.json/active-ids` | All sellable activity IDs grouped by supplier. **Use for incremental sync.** |
| GET | `/activity.json/list-updated?fromDate&toDate` | IDs + lastModified timestamps changed in an interval (ISO `yyyy-MM-ddTHH:mm:ss.SSS`). |
| GET | `/activity.json/list-by-id?ids=1,2,3&lang=EN&currency=USD` | Bulk fetch many activities in one call (returns `SearchResultsDto`). |
| POST | `/activity.json/search?lang&currency` | Paginated search with filters (`ActivityQuery`). |
| GET | `/activity.json/{id}?lang&currency` | Full activity detail (`ActivityDto`) — includes photos, agenda, languages, vendor, cancellation policy, pricing categories. |
| GET | `/activity.json/slug/{slug}?lang` | Look up by slug. |
| GET | `/activity.json/{id}/pickup-places?lang&currency` | Pickup/dropoff places. |

### 4.2 Availability + pricing

| Verb | Path | Purpose |
|---|---|---|
| GET | `/activity.json/{id}/availabilities?start=YYYY-MM-DD&end=YYYY-MM-DD&lang&currency&includeSoldOut` | All `ActivityAvailabilityDto` records in a date range. |
| GET | `/activity.json/{id}/upcoming-availabilities/{max}?lang&includeSoldOut` | Next `max` upcoming slots (handy for product page). |
| GET | `/activity.json/{id}/price-list?currency` | Full price grid by date range / rate / pricing category. |

`ActivityAvailabilityDto.id` is the canonical slot identifier — format: `{startTimeId}_{YYYYMMDD}` (e.g. `4373494_20260515`). When booking you pass `startTimeId` (int) plus `date`, not this composite id.

### 4.3 Shopping cart (tag `shopping-cart`)

You generate `sessionId` on your side (any UUID/string). It's the customer's cart key.

| Verb | Path | Purpose |
|---|---|---|
| GET | `/shopping-cart.json/session/{sessionId}?lang&currency` | Fetch the cart. |
| POST | `/shopping-cart.json/session/{sessionId}/activity?lang&currency&trackingCode` | Add an activity booking. Body: `ActivityBookingRequestDto`. |
| GET | `/shopping-cart.json/session/{sessionId}/remove-activity/{activityBookingId}` | Remove one activity booking. |
| GET | `/shopping-cart.json/session/{sessionId}/remove-extra/{bType}/{bId}/{eId}` | Remove an extra. |
| POST | `/shopping-cart.json/session/{sessionId}/accommodation` / `/route` | (Same pattern for hotels / transport.) |

There is also a legacy `cart.json/{sessionId}` namespace with promo-code and gift-card helpers — covered in § 4.7.

### 4.4 Checkout (tag `checkout`)

| Verb | Path | Purpose |
|---|---|---|
| GET | `/checkout.json/options/shopping-cart/{sessionId}` | Get allowed `checkoutOption` + `paymentMethod` for this cart, plus required questions. |
| POST | `/checkout.json/options/booking-request` | Same, but for a direct (cartless) `BookingRequest`. |
| POST | `/checkout.json/submit?lang` | Process the checkout. Body: `CheckoutRequest`. |
| POST | `/checkout.json/confirm-reserved/{code}` | Confirm a reservation already in `RESERVED` state. Body: `BookingConfirmation`. |

`CheckoutRequest.checkoutOption` enum: `AGENT_AFFILIATE`, `AGENT_CUSTOMER`, `AGENT_RESELLER`, `CUSTOMER_FULL_PAYMENT`, `CUSTOMER_PARTIAL_PAYMENT`, `CUSTOMER_NO_PAYMENT`.
`CheckoutRequest.paymentMethod` enum: `CARD`, `CASH`, `VOUCHER`, `RESERVE_FOR_EXTERNAL_PAYMENT`.
`CheckoutRequest.source` enum: `SHOPPING_CART` or `DIRECT_REQUEST`.

### 4.5 Booking lifecycle (tag `booking`)

| Verb | Path | Purpose |
|---|---|---|
| POST | `/booking.json/guest/{sessionId}/reserve` | Reserve everything in the cart before payment. Returns `BookingDetailsDto`. |
| GET | `/booking.json/guest/{sessionId}/reserved` | List reserved bookings for a session. |
| GET | `/booking.json/{confirmationCode}/confirm` | Confirm a previously reserved booking. |
| GET | `/booking.json/{confirmationCode}/abort-reserved` | Drop a reservation. |
| GET | `/booking.json/{confirmationCode}/move-back-to-cart/session/{sessionId}` | Roll back from RESERVED to cart. |
| POST | `/booking.json/activity-booking/reserve-and-confirm` | One-shot booking that bypasses the cart entirely. Body: `SingleActivityBookingRequestDto`. |
| GET | `/booking.json/booking/{confirmationCode}` | Full booking lookup. |
| GET | `/booking.json/activity-booking/{id}` | Product-level booking lookup. |
| GET | `/booking.json/cancel-booking/{confirmationCode}` | Cancel the whole booking. |
| GET | `/booking.json/cancel-product-booking/{productConfirmationCode}` | Cancel one product line. |
| POST | `/booking.json/edit` | Edit a confirmed booking. |
| POST | `/booking.json/booking-search` / `/product-booking-search` | Search existing bookings. |
| GET | `/booking.json/activity-booking/{productConfirmationCode}/ticket` | Get ticket file. |

### 4.6 Questions (tag `question`)

| Verb | Path | Purpose |
|---|---|---|
| GET | `/question.json/shopping-cart/{sessionId}?lang` | Returns all question specs needed before checkout. |
| GET | `/question.json/booking/{bookingId}?lang` | Questions on an existing booking. |
| GET | `/question.json/activity-booking/{activityBookingId}?lang` | Per-product questions. |

You **must** answer every required question before calling `/checkout.json/submit`. Answers flow in via `BookingRequest.mainContactDetails` and per-product `AnswerDto[]` arrays.

### 4.7 Misc helpers

| Verb | Path | Purpose |
|---|---|---|
| GET | `/cart.json/{sessionId}/apply-promo-code/{promoCode}` | Apply promo code. |
| GET | `/cart.json/{sessionId}/remove-promo-code` | Remove it. |
| GET | `/cart.json/{sessionId}/apply-gift-card/{giftCardCode}` | Apply gift card. |
| GET | `/cart.json/{sessionId}/track-affiliate/{affiliateCode}` | Attach an affiliate. |
| GET | `/category.json/{productType}` | List categories per product type. |
| GET | `/country.json/findAll` | Country/nationality reference. |
| GET | `/currency.json/findAll` | Supported currencies. |
| GET | `/language.json/findAll` | Supported languages. |
| GET | `/tag.json/groups` | All tag groups (used by `ActivityDto.tagGroups`). |
| GET | `/product-list.json/list` / `/{id}` / `/slug/{slug}` | Curated product lists. |

### 4.8 Routes / accommodation (mention)

Same shapes as activities but under `/route.json/*` and `/accommodation.json/*`. Booking creation: `/booking.json/route-booking/reserve-and-confirm`, `/booking.json/accommodation-booking/reserve-and-confirm`. Add to cart via `/shopping-cart.json/session/{sessionId}/route` and `/accommodation`.

---

## 5. Photo handling

Bokun returns photos in two forms:

```json
"keyPhoto": {
  "id": 12345,
  "originalUrl": "https://bokun.s3.amazonaws.com/8d17731a-bbde-4dc2-806f-2ddf810784f8.jpg",
  "width": "720", "height": "480",
  "alternateText": "...",
  "derived": [
    { "name": "thumbnail", "url": "https://imgcdn.bokun.tools/8d17731a-...?w=80&h=80&mode=crop" },
    { "name": "preview",   "url": "https://imgcdn.bokun.tools/8d17731a-...?w=300&h=300" },
    { "name": "large",     "url": "https://imgcdn.bokun.tools/8d17731a-...?w=660&h=660" }
  ],
  "fileName": "/8d17731a-bbde-4dc2-806f-2ddf810784f8.jpg"
}
```

Rules for our system:

1. **Always store `id` + `originalUrl`.** The id is stable; the host can change.
2. **Use derived URLs in UI** — they're served from the Bokun image CDN (`imgcdn.bokun.tools`) and pre-sized. Names observed: `thumbnail`, `preview`, `large`.
3. The full activity returns `keyPhoto` (cover) plus `photos: PhotoDto[]` (gallery). Use `keyPhoto` for thumbnails/cards and `photos` for the product page gallery.
4. If you mirror images to your own CDN, fetch `originalUrl` (S3) — those are the masters. Re-derive sizes on your side.
5. `agendaItems[*].keyPhoto` / `photos` exist per itinerary step on multi-day tours.

---

## 6. Data model — what to ingest

A full `ActivityDto` (sample saved at `/tmp/bokun-sample-activity.json`) carries everything you need:

| Field | Use |
|---|---|
| `id`, `externalId`, `slug` | Primary keys. Use `id` internally, `slug` for SEO URLs. |
| `title`, `excerpt`, `description` | Card + product page copy. `description` may contain HTML. |
| `keyPhoto`, `photos`, `videos` | Media. |
| `categories`, `tagGroups`, `flags`, `keywords` | Faceting / filtering. |
| `activityType`, `bookingType` (`DATE`, `DATE_AND_TIME`, `PASS`), `meetingType`, `privateActivity` | Booking UX branching. |
| `durationText`, `durationInMinutes` | Card display. |
| `pricingCategories[]` (id, title, ticketCategory enum, minAge, maxAge) | Drives the "how many adults / children / etc." selector. |
| `rates[]` (id, title) | Rate options for a given departure. |
| `cancellationPolicy` | Policy text and penalty rules — surface on product + checkout pages. |
| `languages`, `baseLanguage` | Show language pills. |
| `vendor`, `boxedVendor` | Supplier attribution. |
| `agendaItems[]` | Itinerary section. Each has its own `keyPhoto` + `location`. |
| `location`, `startPoints[]`, `endPoints[]` | Map pin + meeting point list. |
| `lastModified`, `lastPublished` | Cache invalidation key for incremental sync. |
| `reviewRating`, `reviewCount` | Star ratings. |
| `customFields[]` | Free-form supplier data. |

### Recommended persistence shape (sketch)

```
products              (id, bokun_id, supplier_id, slug, title, excerpt, description,
                       booking_type, activity_type, duration_minutes, base_currency,
                       cancellation_policy_id, rating, review_count, last_modified, last_synced_at)
product_photos        (id, product_id, bokun_photo_id, original_url, width, height, alt_text, sort_order, is_key)
product_photo_derived (id, product_photo_id, name, url)
product_pricing_cats  (id, product_id, bokun_pc_id, title, ticket_category, min_age, max_age)
product_rates         (id, product_id, bokun_rate_id, title, priced_per_person, min_per_booking, max_per_booking)
product_categories    (product_id, bokun_category_id)
product_tags          (product_id, group_id, tag_term)
product_languages     (product_id, lang)
product_agenda        (id, product_id, idx, day, title, body_html, location_lat, location_lng)
```

Availability is high-churn — don't persist long-term. Cache for 5–15 minutes or query Bokun on demand for the selected date.

---

## 7. Sync strategy

**Initial load:**

1. `GET /activity.json/active-ids` → set of all sellable IDs.
2. Iterate in batches of ~50: `GET /activity.json/list-by-id?ids=...&lang=EN&currency=USD`.
3. For full detail (photos, agenda), call `GET /activity.json/{id}` per item.
4. Persist + download images (if mirroring).

**Incremental refresh (run hourly or daily):**

```text
GET /activity.json/list-updated?fromDate={last_run}&toDate={now}
  → for each (id, lastModified): re-fetch detail, upsert.
GET /activity.json/active-ids
  → reconcile: anything in our DB but not in active-ids -> mark inactive (don't delete).
```

Stay under 400 rpm: at 1 req/sec you're at 60 rpm and safe.

---

## 8. Booking flows

You have two paths. **Cart flow** for multi-item carts and standard checkout. **Direct (reserve-and-confirm) flow** when you want to skip the cart.

### 8.1 Cart flow (recommended for tour-detail page)

```
                 [browser]                              [Bokun]
generate sessionId (UUID)
                                                        
GET  /activity.json/{id}/availabilities  ───────────►   ActivityAvailabilityDto[]
  → user picks date, time (startTimeId), rateId, pax per category

POST /shopping-cart.json/session/{sessionId}/activity   ShoppingCart
     body: ActivityBookingRequestDto

GET  /question.json/shopping-cart/{sessionId}       ─►  QuestionSpecificationDto[]
  → render contact + per-pax forms

GET  /checkout.json/options/shopping-cart/{sessionId} ► Checkout (allowed options/methods)

POST /booking.json/guest/{sessionId}/reserve         ─► BookingDetailsDto (status=RESERVED)
     body: BookingReservationRequestDto (answers + main contact)

[take payment locally via your PSP, OR pass to Bokun]

POST /checkout.json/submit                           ─► CheckoutResponse (status=CONFIRMED)
     body: CheckoutRequest { source: SHOPPING_CART, shoppingCart, paymentMethod, transactionDetails }
```

`ActivityBookingRequestDto` (the cart line):

```json
{
  "activityId": 1082449,
  "startTimeId": 4373494,
  "date": "2026-05-20",
  "rateId": 2121346,
  "pickup": true,
  "pickupPlaceId": null,
  "pickupPlaceDescription": "Hotel ABC, 123 Main St",
  "dropoff": false,
  "extras": [],
  "pricingCategoryBookings": [
    { "pricingCategoryId": 1048795, "extras": [] },
    { "pricingCategoryId": 1048795, "extras": [] }
  ],
  "flexibleDayOption": null
}
```

Repeat `pricingCategoryBookings` once per passenger (so 2 adults = two entries with `pricingCategoryId` of the Adult category).

### 8.2 Direct flow (single product, our checkout handles payment elsewhere)

```
POST /booking.json/activity-booking/reserve-and-confirm
     body: SingleActivityBookingRequestDto
```

`SingleActivityBookingRequestDto` shape:

```json
{
  "activityRequest": { /* ActivityBookingRequestDto as above */ },
  "customer": {
    "firstName": "Jane", "lastName": "Doe",
    "email": "jane@example.com", "phoneNumber": "+1-555-0100",
    "nationality": "US", "language": "EN"
  },
  "paymentOption": "CUSTOMER_FULL_PAYMENT",
  "manualPayment": { /* CustomerPaymentDto if you collected funds */ },
  "sendCustomerNotification": true,
  "externalBookingReference": "OUR-ORDER-12345",
  "note": "From wcities portal"
}
```

Result: `BookingDetailsDto` with `confirmationCode` and per-product `productConfirmationCode`s. Persist both — they're the handles for lookup, cancel, tickets.

### 8.3 Post-booking

- **Ticket**: `GET /booking.json/activity-booking/{productConfirmationCode}/ticket` — returns the PDF/QR.
- **Cancel one product line**: `GET /booking.json/cancel-product-booking/{productConfirmationCode}`.
- **Cancel whole booking**: `GET /booking.json/cancel-booking/{confirmationCode}`.
- **Customer arrived / no-show**: `GET /booking.json/activity-booking/{confirmationCode}/customer-status/{ARRIVED|NO_SHOW}`.
- **Edit**: `POST /booking.json/edit`.

Penalty rules from the rate's `cancellationPolicy` (see § 9 sample) tell you how much will be charged on cancellation.

---

## 9. Live samples captured against this account

`active-ids`: 10 suppliers, 40 activities total. Top supplier: 7891 with 17 activities.

Example `getActivity(1082449)` highlights:

- Title: "Great Ocean Road 12 apostles PRIVATE Luxury Tour 5 PAX all incl."
- `bookingType: DATE_AND_TIME`, `durationText: "12 hours"`, `meetingType: MEET_ON_LOCATION_OR_PICK_UP`
- 15 photos, all served via `bokun.s3.amazonaws.com` (originals) and `imgcdn.bokun.tools` (derived `thumbnail` / `preview` / `large`).
- Pricing categories: `Adult` (id 1048795, ticketCategory `ADULT`, ages 0-120), `GROUP` (1163120), `VEHICLE` (1174370).
- Rates: id 2121346 "Main attractions incl pickup", id 2121345 "PRIVATE LUXURY", id 2268986 "Large Group".
- Cancellation policy `id 240284 "Standard Viator policy"`: 100% penalty within 24h cutoff.
- Languages: `EN_GB, de, es_419, ja, id, fr, zh`.
- Default supplier currency `AUD`; the API returns `isPriceConverted: true, conversionRate: 0.73` when fetched in USD.

Upcoming availability sample for that activity:

```text
id=4373494_20260515 startTimeId=4373494  Fri 15.May'26 06:30  seats=10 soldOut=n  rates=[2121346]
id=4269477_20260515 startTimeId=4269477  Fri 15.May'26 06:50  seats=10 soldOut=n
id=4271640_20260515 startTimeId=4271640  Fri 15.May'26 06:51  seats=10 soldOut=n
```

---

## 10. Error handling

- **400** — malformed request / failed validation. Body has detail.
- **401** — signature mismatch or stale `X-Bokun-Date`. Re-check the path you signed exactly equals the one you sent (including query string) and that the date is current UTC.
- **403** — credentials lack the scope for that endpoint.
- **404** — id/slug not found, or sessionId not found.
- **409** — slot sold out / availability changed mid-flow. Re-fetch availability and start over.
- **429** — rate limited. Sleep `Retry-After` seconds.
- **5xx** — retry with exponential backoff (cap at 3 retries).

Always log the full request path + status; never log the secret key.

---

## 11. Security checklist before going live

- [ ] Rotate the access/secret pair shared in chat — they were exposed in plaintext.
- [ ] Store keys in env or a secrets manager. Never in git.
- [ ] All Bokun calls server-side. The browser must never see the secret.
- [ ] Restrict outbound calls to `api.bokun.io` from the integration service.
- [ ] Webhook receivers (if you enable them) must verify the Bokun signature header.
- [ ] Persist `confirmationCode` against your own order id so customer support can reconcile.

---

## 12. Quick reference — minimal PHP usage

```php
require __DIR__ . '/BokunClient.php';

$bokun = new BokunClient(getenv('BOKUN_ACCESS_KEY'), getenv('BOKUN_SECRET_KEY'));

// Discovery
$ids       = $bokun->activeActivityIds()['body'];
$detail    = $bokun->getActivity(1082449, ['lang' => 'EN', 'currency' => 'USD'])['body'];
$slots     = $bokun->upcomingAvailabilities(1082449, 5)['body'];

// Search
$results   = $bokun->activitySearch([
    'page' => 1, 'pageSize' => 20,
    'textFilter' => ['text' => 'great ocean'],
])['body'];

// Cart flow
$sessionId = bin2hex(random_bytes(16));
$cart = $bokun->addActivityToCart($sessionId, [
    'activityId'  => 1082449,
    'startTimeId' => 4373494,
    'date'        => '2026-05-20',
    'rateId'      => 2121346,
    'pricingCategoryBookings' => [
        ['pricingCategoryId' => 1048795, 'extras' => []],
        ['pricingCategoryId' => 1048795, 'extras' => []],
    ],
    'pickup'  => false,
    'dropoff' => false,
    'extras'  => [],
])['body'];

// Direct flow
$booking = $bokun->reserveAndConfirmActivity([
    'activityRequest' => [
        'activityId'  => 1082449,
        'startTimeId' => 4373494,
        'date'        => '2026-05-20',
        'rateId'      => 2121346,
        'pricingCategoryBookings' => [['pricingCategoryId' => 1048795, 'extras' => []]],
    ],
    'customer' => [
        'firstName' => 'Jane', 'lastName' => 'Doe',
        'email' => 'jane@example.com', 'phoneNumber' => '+15550100',
        'nationality' => 'US', 'language' => 'EN',
    ],
    'paymentOption' => 'CUSTOMER_FULL_PAYMENT',
    'sendCustomerNotification' => true,
    'externalBookingReference' => 'WCITIES-' . time(),
])['body'];
```

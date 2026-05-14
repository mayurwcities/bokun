# 63. Set accommodation-booking customer status

**Method:** `GET`
**Path:** `/booking.json/accommodation-booking/{confirmationCode}/customer-status/{status}`
**Summary:** Same as #62 but for accommodation product bookings.
**Path / query params (example):**

```json
{
    "confirmationCode": "ACC-1234",
    "status": "ARRIVED"
}
```
**Expected response (shape):**

```json
[
    "/* AccommodationBookingDetailsDto */"
]
```

**Status:** STUB — not invoked against production.

> Not invoked.


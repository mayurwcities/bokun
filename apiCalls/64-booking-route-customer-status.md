# 64. Set route-booking customer status

**Method:** `GET`
**Path:** `/booking.json/route-booking/{confirmationCode}/customer-status/{status}`
**Summary:** Same as #62 but for transport route bookings.
**Path / query params (example):**

```json
{
    "confirmationCode": "RT-1234",
    "status": "NO_SHOW"
}
```
**Expected response (shape):**

```json
[
    "/* RouteBookingDetailsDto */"
]
```

**Status:** STUB — not invoked against production.

> Not invoked.


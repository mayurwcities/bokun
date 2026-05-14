# 69. Activity booking ticket

**Method:** `GET`
**Path:** `/booking.json/activity-booking/{productConfirmationCode}/ticket`
**Summary:** Returns the ticket file (PDF / image with QR) for the product booking.
**Path / query params (example):**

```json
{
    "productConfirmationCode": "HIG-T130778375"
}
```
**Expected response (shape):**

```json
[
    "<binary PDF>"
]
```

**Status:** STUB — not invoked against production.

> Not invoked — requires a CONFIRMED booking.


# 68. Booking summary

**Method:** `GET`
**Path:** `/booking.json/{id}/summary`
**Summary:** Lightweight booking summary by id.
**Path / query params (example):**

```json
{
    "id": 123456789
}
```
**Expected response (shape):**

```json
{
    "confirmationCode": "WC-A1B2C3",
    "status": "CONFIRMED",
    "totalPrice": 190
}
```

**Status:** STUB — not invoked against production.

> Not invoked.


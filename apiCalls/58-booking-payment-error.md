# 58. Report a payment error on a booking

**Method:** `GET`
**Path:** `/booking.json/{confirmationCode}/payment-error`
**Summary:** Inform Bokun that the payment failed for this confirmation code (so internal state reflects it).
**Path / query params (example):**

```json
{
    "confirmationCode": "WC-A1B2C3"
}
```
**Expected response (shape):**

```json
{
    "result": "recorded"
}
```

**Status:** STUB — not invoked against production.

> Not invoked.


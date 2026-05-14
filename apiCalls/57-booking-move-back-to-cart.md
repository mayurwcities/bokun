# 57. Move reserved booking back to cart

**Method:** `GET`
**Path:** `/booking.json/{confirmationCode}/move-back-to-cart/session/{sessionId}`
**Summary:** Reverse a RESERVED booking back into a cart session.
**Path / query params (example):**

```json
{
    "confirmationCode": "WC-A1B2C3",
    "sessionId": "{your-session-id}"
}
```
**Expected response (shape):**

```json
[
    "/* ShoppingCart payload */"
]
```

**Status:** STUB — not invoked against production.

> Not invoked.


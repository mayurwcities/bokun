# 33. Cart apply promo code

**Method:** `GET`
**Path:** `/cart.json/{sessionId}/apply-promo-code/{promoCode}`
**Path / query params:**

```json
{
    "sessionId": "wc-allapi-76cf80056f2c",
    "promoCode": "SAMPLE_PROMO"
}
```

> Uses an invalid code to capture the error response shape.

**Status:** ERROR

```text
Bokun GET /cart.json/wc-allapi-76cf80056f2c/apply-promo-code/SAMPLE_PROMO -> HTTP 400 :: {"message":"Promo code: NOT_FOUND","fields":{"reason":"NOT_FOUND"}}
```

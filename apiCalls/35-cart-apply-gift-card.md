# 35. Cart apply gift card

**Method:** `GET`
**Path:** `/cart.json/{sessionId}/apply-gift-card/{giftCardCode}`
**Path / query params:**

```json
{
    "sessionId": "wc-allapi-76cf80056f2c",
    "giftCardCode": "SAMPLE_GIFT"
}
```

> Uses an invalid code to capture the error response shape.

**Status:** ERROR

```text
Bokun GET /cart.json/wc-allapi-76cf80056f2c/apply-gift-card/SAMPLE_GIFT -> HTTP 400 :: {"message":"NOT_FOUND","fields":{"errorType":"NOT_FOUND"}}
```

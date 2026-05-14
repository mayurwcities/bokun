# 78. Remove extra from booking line

**Method:** `GET`
**Path:** `/shopping-cart.json/session/{sessionId}/remove-extra/{bType}/{bId}/{eId}`
**Summary:** Remove an "extra" (add-on) from a booking line. bType is the product type (activity/accommodation/route).
**Path / query params (example):**

```json
{
    "sessionId": "{your-session-id}",
    "bType": "activity",
    "bId": 0,
    "eId": 0
}
```
**Expected response (shape):**

```json
[
    "/* ShoppingCart */"
]
```

**Status:** STUB — not invoked against production.

> Not invoked.


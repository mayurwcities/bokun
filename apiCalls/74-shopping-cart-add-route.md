# 74. Add route booking to cart

**Method:** `POST`
**Path:** `/shopping-cart.json/session/{sessionId}/route`
**Summary:** Add a TransportBookingRequest to the cart.
**Request body (example):**

```json
{
    "departureDate": "2026-05-20",
    "pathSegments": [
        {
            "routeId": 1234,
            "legs": [
                {
                    "scheduleId": 567
                }
            ]
        }
    ],
    "passengers": [
        {
            "pricingCategoryId": 1,
            "count": 2
        }
    ]
}
```
**Expected response (shape):**

```json
[
    "/* ShoppingCart */"
]
```

**Status:** STUB — not invoked against production.

> No transport routes; not invoked.


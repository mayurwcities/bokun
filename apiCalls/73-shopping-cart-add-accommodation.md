# 73. Add accommodation booking to cart

**Method:** `POST`
**Path:** `/shopping-cart.json/session/{sessionId}/accommodation`
**Summary:** Add an AccommodationBookingRequest to the cart.
**Request body (example):**

```json
{
    "accommodationId": 999,
    "startDate": "2026-05-15",
    "endDate": "2026-05-17",
    "rooms": [
        {
            "roomId": 1,
            "rateId": 2,
            "adults": 2,
            "children": []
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

> No accommodation products on this account; not invoked.


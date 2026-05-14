# 44. Product booking search

**Method:** `POST`
**Path:** `/booking.json/product-booking-search`
**Summary:** Search at product-booking grain (one row per activity/route line).
**Request body:**

```json
{
    "pageSize": 5,
    "page": 1
}
```

**Response status:** `200`

**Response body:**

```json
{
    "tookInMillis": 650,
    "totalHits": 0,
    "query": {
        "page": 1,
        "pageSize": 5,
        "excludeComboBookings": false
    },
    "results": []
}
```

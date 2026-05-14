# 43. Booking search

**Method:** `POST`
**Path:** `/booking.json/booking-search`
**Summary:** Search existing bookings (filters in body).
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
    "tookInMillis": 107,
    "totalHits": 0,
    "labelsAggregation": {
        "name": "bookingLabels",
        "title": null,
        "entries": [],
        "flags": [],
        "multipleSelection": false,
        "sortedEntries": []
    },
    "productLabelsAggregation": {
        "name": "productBookingLabels",
        "title": null,
        "entries": [],
        "flags": [],
        "multipleSelection": false,
        "sortedEntries": []
    },
    "numberOfOpenConversations": 0,
    "numberOfConversationsAwaitingReply": 0,
    "items": []
}
```

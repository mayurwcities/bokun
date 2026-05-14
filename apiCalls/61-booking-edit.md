# 61. Edit a confirmed booking

**Method:** `POST`
**Path:** `/booking.json/edit`
**Summary:** Modify a confirmed booking (date, pax, etc.). Payload mirrors BookingRequest with the bookingId.
**Request body (example):**

```json
{
    "bookingId": 123456789,
    "activityBookings": [],
    "mainContactDetails": []
}
```
**Expected response (shape):**

```json
{
    "bookingId": 123456789,
    "confirmationCode": "WC-A1B2C3",
    "status": "CONFIRMED",
    "currency": "USD",
    "totalPrice": 190,
    "totalPaid": 190,
    "totalDue": 0,
    "customer": {
        "firstName": "Jane",
        "lastName": "Doe",
        "email": "jane@example.com"
    },
    "activityBookings": [
        {
            "id": 130778375,
            "productConfirmationCode": "HIG-T130778375",
            "status": "CONFIRMED"
        }
    ]
}
```

**Status:** STUB — not invoked against production.

> Not invoked.


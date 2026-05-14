# 52. Reserve and confirm accommodation

**Method:** `POST`
**Path:** `/booking.json/accommodation-booking/reserve-and-confirm`
**Summary:** Direct single-product hotel/lodging booking.
**Request body (example):**

```json
{
    "accommodationRequest": {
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
    },
    "customer": {
        "firstName": "Jane",
        "lastName": "Doe",
        "email": "jane@example.com"
    },
    "paymentOption": "CUSTOMER_FULL_PAYMENT"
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

> No accommodation products on this account; not invoked.


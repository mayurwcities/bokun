# 59. Cancel a whole booking

**Method:** `GET`
**Path:** `/booking.json/cancel-booking/{confirmationCode}`
**Summary:** Cancel every product line on the booking. Applies cancellationPolicy penalty.
**Path / query params (example):**

```json
{
    "confirmationCode": "WC-A1B2C3"
}
```
**Expected response (shape):**

```json
{
    "bookingId": 123456789,
    "confirmationCode": "WC-A1B2C3",
    "status": "CANCELLED",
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

> Not invoked. Penalty amount depends on rate.cancellationPolicy.


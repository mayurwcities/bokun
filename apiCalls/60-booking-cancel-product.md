# 60. Cancel one product line on a booking

**Method:** `GET`
**Path:** `/booking.json/cancel-product-booking/{productConfirmationCode}`
**Summary:** Cancel a single activity/route/accommodation line within a multi-product booking.
**Path / query params (example):**

```json
{
    "productConfirmationCode": "HIG-T130778375"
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


# 50. Reserve and confirm activity (direct, no cart)

**Method:** `POST`
**Path:** `/booking.json/activity-booking/reserve-and-confirm`
**Summary:** One-shot single-product booking that bypasses the cart entirely.
**Request body (example):**

```json
{
    "activityRequest": {
        "activityId": 120538,
        "startTimeId": 238009,
        "date": "2026-05-15",
        "rateId": 1251952,
        "pickup": false,
        "dropoff": false,
        "extras": [],
        "pricingCategoryBookings": [
            {
                "pricingCategoryId": 291078,
                "extras": []
            },
            {
                "pricingCategoryId": 291078,
                "extras": []
            }
        ]
    },
    "customer": {
        "firstName": "Jane",
        "lastName": "Doe",
        "email": "jane@example.com",
        "phoneNumber": "+1-555-0100",
        "nationality": "US",
        "language": "EN"
    },
    "paymentOption": "CUSTOMER_FULL_PAYMENT",
    "sendCustomerNotification": true,
    "externalBookingReference": "WCITIES-1747200500",
    "note": "From wcities portal"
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

> Would create a real CONFIRMED booking. Not invoked.


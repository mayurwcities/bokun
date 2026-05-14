# 51. Reserve and confirm route booking

**Method:** `POST`
**Path:** `/booking.json/route-booking/reserve-and-confirm`
**Summary:** Direct single-product transport booking.
**Request body (example):**

```json
{
    "routeRequest": {
        "departureDate": "2026-05-20",
        "pathSegments": [
            {
                "routeId": 1234,
                "legs": [
                    {
                        "routeId": 1234,
                        "scheduleId": 567,
                        "departureFlight": "08:00"
                    }
                ]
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

> No transport routes on this account; not invoked.


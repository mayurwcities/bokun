# 53. Reserve all items in a session cart

**Method:** `POST`
**Path:** `/booking.json/guest/{sessionId}/reserve`
**Summary:** Soft-hold every line in the cart (2-phase flow). Returns a BookingDetailsDto in RESERVED state.
**Path / query params (example):**

```json
{
    "sessionId": "{your-session-id}",
    "currency": "USD"
}
```
**Request body (example):**

```json
{
    "answers": {
        "bookingAnswers": {
            "mainContactDetails": [
                {
                    "questionId": "firstName",
                    "values": [
                        "Jane"
                    ]
                },
                {
                    "questionId": "lastName",
                    "values": [
                        "Doe"
                    ]
                },
                {
                    "questionId": "email",
                    "values": [
                        "jane@example.com"
                    ]
                },
                {
                    "questionId": "phoneNumber",
                    "values": [
                        "+1-555-0100"
                    ]
                }
            ],
            "activityBookings": []
        }
    },
    "createPaymentsAutomatically": false,
    "deposit": false
}
```
**Expected response (shape):**

```json
{
    "bookingId": 123456789,
    "confirmationCode": "WC-A1B2C3",
    "status": "RESERVED",
    "currency": "USD",
    "totalPrice": 190,
    "totalPaid": 0,
    "totalDue": 190,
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

> Holds the slot; payment can be taken next via /checkout.json/confirm-reserved or /booking.json/{code}/confirm. Not invoked here.


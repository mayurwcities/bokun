# 55. Confirm a reserved checkout (with payment details)

**Method:** `POST`
**Path:** `/checkout.json/confirm-reserved/{code}`
**Summary:** After taking payment externally, post the transaction so Bokun moves the booking from RESERVED to CONFIRMED.
**Path / query params (example):**

```json
{
    "code": "WC-A1B2C3"
}
```
**Request body (example):**

```json
{
    "transactionDetails": {
        "transactionId": "pi_3OabC2...",
        "transactionStatus": "AUTHORISED",
        "paidAmount": 190,
        "currency": "USD"
    },
    "amount": 190,
    "currency": "USD",
    "sendNotificationToMainContact": true,
    "showPricesInNotification": true,
    "externalBookingReference": "WCITIES-1747200500"
}
```
**Expected response (shape):**

```json
{
    "booking": {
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
    },
    "bookingHash": "abc123...",
    "redirectRequest": null,
    "travelDocuments": null
}
```

**Status:** STUB — not invoked against production.

> Not invoked.


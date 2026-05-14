# 49. Submit checkout

**Method:** `POST`
**Path:** `/checkout.json/submit`
**Summary:** Final cart-flow step. Creates a real booking and triggers payment / external-payment record.
**Path / query params (example):**

```json
{
    "lang": "EN"
}
```
**Request body (example):**

```json
{
    "checkoutOption": "CUSTOMER_FULL_PAYMENT",
    "paymentMethod": "RESERVE_FOR_EXTERNAL_PAYMENT",
    "source": "SHOPPING_CART",
    "shoppingCart": {
        "uuid": "wc-80d55fa9...",
        "externalBookingReference": "WCITIES-1747200500",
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
            "activityBookings": [
                {
                    "bookingId": 130778375,
                    "answers": [],
                    "passengers": [
                        {
                            "bookingId": 335206664,
                            "pricingCategoryId": 291078,
                            "passengerDetails": [],
                            "answers": [],
                            "extras": []
                        },
                        {
                            "bookingId": 335206665,
                            "pricingCategoryId": 291078,
                            "passengerDetails": [],
                            "answers": [],
                            "extras": []
                        }
                    ],
                    "pickupAnswers": [],
                    "dropoffAnswers": []
                }
            ]
        }
    },
    "amount": 190,
    "currency": "USD",
    "transactionDetails": {
        "transactionId": "pi_3OabC2...",
        "transactionStatus": "AUTHORISED",
        "paidAmount": 190,
        "currency": "USD"
    },
    "sendNotificationToMainContact": true,
    "showPricesInNotification": true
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

> Would create a real RESERVED/CONFIRMED booking on our live channel and trigger a customer email. Not invoked. Use `bookFlow.php --submit` to actually exercise this when you are ready.


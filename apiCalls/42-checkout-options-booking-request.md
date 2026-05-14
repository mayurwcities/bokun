# 42. Checkout options for direct booking request

**Method:** `POST`
**Path:** `/checkout.json/options/booking-request`
**Summary:** Like the cart variant but for a one-shot BookingRequest.
**Request body:**

```json
{
    "directBooking": {
        "activityBookings": [
            {
                "activityId": 120538,
                "startTimeId": 238009,
                "date": "2026-05-15",
                "rateId": 1251952,
                "pricingCategoryBookings": [
                    {
                        "pricingCategoryId": 291078,
                        "extras": []
                    }
                ]
            }
        ],
        "mainContactDetails": []
    },
    "currency": "USD"
}
```

**Response status:** `200`

**Response body:**

```json
{
    "options": [
        {
            "type": "CUSTOMER_NO_PAYMENT",
            "label": "Pay later",
            "questions": [
                {
                    "questionId": "sendNotificationToMainContact",
                    "label": "Send notification to main contact",
                    "dataType": "BOOLEAN",
                    "required": true,
                    "requiredBeforeDeparture": false,
                    "selectFromOptions": false,
                    "selectMultiple": false
                },
                {
                    "questionId": "showPricesInNotification",
                    "label": "Show prices in notification",
                    "dataType": "BOOLEAN",
                    "required": false,
                    "requiredBeforeDeparture": false,
                    "defaultValue": "true",
                    "selectFromOptions": false,
                    "selectMultiple": false
                }
            ],
            "amount": 0,
            "amountMinor": 0,
            "currency": "USD",
            "formattedAmount": "$ 0.00",
            "partialPayment": false,
            "invoice": {
                "id": 1,
                "issueDate": 1778739645059,
                "currency": "USD",
                "includedAppliedTaxes": [],
                "excludedAppliedTaxes": [],
                "issuer": {
                    "id": 139390,
                    "title": "eventseeker",
                    "externalId": "",
                    "flags": []
                },
                "issuerCompany": {
                    "registrationNumber": "",
                    "vatRegistrationNumber": ""
                },
                "customLineItems": [],
                "productInvoices": [],
                "payments": [],
                "appliedFees": [],
                "remainingAmountAsMoney": {
                    "amount": 0,
                    "currency": "USD"
                },
                "issuerName": "eventseeker",
                "totalFeesAsMoney": {
                    "amount": 0,
                    "currency": "USD"
                },
                "totalDueAsMoney": {
                    "amount": 0,
                    "currency": "USD"
                },
                "totalBookingFeePercent": 0,
                "invoiceNumber": "C-1",
                "lodgingTaxes": [],
                "totalBookingFeeAsMoney": {
                    "amount": 0,
                    "currency": "USD"
                },
                "totalDueWithoutExcludedTaxAsMoney": {
                    "amount": 0,
                    "currency": "USD"
                },
                "recipientName": "",
                "remainingAmountAsText": "$0.00",
                "totalFeesAsText": "$0.00",
                "totalIncludedTaxAsMoney": {
                    "amount": 0,
                    "currency": "USD"
                },
                "free": true,
                "totalDiscountedAsMoney": {
                    "amount": 0,
                    "currency": "USD"
                },
                "totalAsMoney": {
                    "amount": 0,
                    "currency": "USD"
                },
                "totalExcludedTaxAsMoney": {
                    "amount": 0,
                    "currency": "USD"
                },
                "totalDiscountAsMoney": {
                    "amount": 0,
                    "currency": "USD"
                },
                "totalTaxAsMoney": {
                    "amount": 0,
                    "currency": "USD"
                },
                "strikeThroughTotalAsMoney": {
                    "amount": 0,
                    "currency": "USD"
                },
                "totalAsText": "$0.00",
                "totalWithExcludedTaxAsMoney": {
                    "amount": 0,
                    "currency": "USD"
                },
                "totalDiscountedAsText": "$0.00",
                "totalDiscountAsText": "$0.00",
                "totalDueAsText": "$0.00",
                "excludedTaxes": false,
                "totalExcludedTaxAsText": "$0.00",
                "includedTaxes": false,
                "totalIncludedTaxAsText": "$0.00",
                "totalTaxAsText": "$0.00",
                "strikeThroughTotalAsText": "$0.00"
            },
            "isDiscountPercentage": false,
            "isDiscountApplied": false,
            "depositAsPercentage": false
        }
    ],
    "questions": {
        "mainContactDetails": [
            {
                "questionId": "firstName",
                "label": "First name",
                "dataType": "SHORT_TEXT",
                "required": true,
                "requiredBeforeDeparture": false,
                "selectFromOptions": false,
                "selectMultiple": false
            },
            {
                "questionId": "lastName",
                "label": "Last name",
                "dataType": "SHORT_TEXT",
                "required": true,
                "requiredBeforeDeparture": false,
                "selectFromOptions": false,
                "selectMultiple": false
            },
            {
                "questionId": "email",
                "label": "Your email address",
                "dataType": "SHORT_TEXT",
                "dataFormat": "EMAIL_ADDRESS",
                "required": true,
                "requiredBeforeDeparture": false,
                "selectFromOptions": false,
                "selectMultiple": false
            },
            {
                "questionId": "subscribeToMailingList",
                "label": "Email me with news and offers",
                "dataType": "CHECKBOX_TOGGLE",
                "required": false,
                "requiredBeforeDeparture": false,
                "selectFromOptions": false,
                "selectMultiple": false
            }
        ]
    }
}
```

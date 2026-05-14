# 48. Cart remove (legacy /cart.json/{sessionId}/remove/{productConfirmationCode})

**Method:** `GET`
**Path:** `/cart.json/{sessionId}/remove/{productBookingConfirmationCode}`
**Path / query params:**

```json
{
    "sessionId": "wc-allapi-76cf80056f2c",
    "productBookingConfirmationCode": "HIG-T130781410"
}
```

**Response status:** `200`

**Response body:**

```json
{
    "sessionId": "wc-allapi-76cf80056f2c",
    "sellerId": "139390",
    "customerUUID": null,
    "lastAccessDate": 1778739623000,
    "totalPrice": 0,
    "totalPriceInInvoiceCurrency": 0,
    "accommodationBookings": [],
    "activityBookings": [],
    "routeBookings": [],
    "giftCardBookings": [],
    "promoCode": null,
    "giftCard": null,
    "customerInvoice": {
        "id": 528763818,
        "issueDate": 1778739655000,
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
        "issuerName": "eventseeker",
        "totalDueAsMoney": {
            "amount": 0,
            "currency": "USD"
        },
        "totalBookingFeePercent": 0,
        "totalFeesAsMoney": {
            "amount": 0,
            "currency": "USD"
        },
        "invoiceNumber": "C-528763818",
        "lodgingTaxes": [],
        "totalFeesAsText": "$0.00",
        "totalBookingFeeAsMoney": {
            "amount": 0,
            "currency": "USD"
        },
        "totalDueWithoutExcludedTaxAsMoney": {
            "amount": 0,
            "currency": "USD"
        },
        "recipientName": "",
        "totalDiscountedAsMoney": {
            "amount": 0,
            "currency": "USD"
        },
        "totalAsMoney": {
            "amount": 0,
            "currency": "USD"
        },
        "free": true,
        "totalExcludedTaxAsMoney": {
            "amount": 0,
            "currency": "USD"
        },
        "totalIncludedTaxAsMoney": {
            "amount": 0,
            "currency": "USD"
        },
        "totalDiscountAsMoney": {
            "amount": 0,
            "currency": "USD"
        },
        "strikeThroughTotalAsMoney": {
            "amount": 0,
            "currency": "USD"
        },
        "excludedTaxes": false,
        "totalTaxAsMoney": {
            "amount": 0,
            "currency": "USD"
        },
        "includedTaxes": false,
        "totalAsText": "$0.00",
        "totalWithExcludedTaxAsMoney": {
            "amount": 0,
            "currency": "USD"
        },
        "totalDiscountedAsText": "$0.00",
        "totalDiscountAsText": "$0.00",
        "totalDueAsText": "$0.00",
        "totalExcludedTaxAsText": "$0.00",
        "totalIncludedTaxAsText": "$0.00",
        "totalTaxAsText": "$0.00",
        "strikeThroughTotalAsText": "$0.00"
    },
    "customerInvoiceInInvoiceCurrency": null,
    "singleAllowedCurrency": "USD",
    "reservationTimeoutDefined": false,
    "reservationTimeout": 0,
    "size": 0
}
```

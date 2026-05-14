# 41. Checkout options for shopping cart

**Method:** `GET`
**Path:** `/checkout.json/options/shopping-cart/{sessionId}`
**Summary:** Returns allowed CheckoutOption[] for this cart + required questions.
**Path / query params:**

```json
{
    "sessionId": "wc-allapi-76cf80056f2c"
}
```

**Response status:** `200`

**Response body:**

```json
{
    "options": [
        {
            "type": "CUSTOMER_FULL_PAYMENT",
            "label": "Full payment",
            "amount": 190,
            "amountMinor": 19000,
            "currency": "USD",
            "formattedAmount": "$ 190.00",
            "partialPayment": false,
            "invoice": {
                "id": 528763777,
                "issueDate": 1778739642000,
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
                "productInvoices": [
                    {
                        "id": 246283879,
                        "currency": "USD",
                        "includedAppliedTaxes": [],
                        "excludedAppliedTaxes": [],
                        "productBookingId": 130781410,
                        "title": "Los Cabos Arch and Playa del Amor Tour by Glass Bottom Kayak - Fri, May 15 2026 - 9:00 AM",
                        "product": {
                            "id": 120538,
                            "title": "Los Cabos Arch and Playa del Amor Tour by Glass Bottom Kayak",
                            "flags": [],
                            "keyPhoto": {
                                "id": 11042344,
                                "originalUrl": "https://bokun.s3.amazonaws.com/ca785831-72c9-4a07-977b-66ebaf27e353.jpeg",
                                "description": null,
                                "alternateText": null,
                                "height": "3456",
                                "width": "5184",
                                "fileName": "/ca785831-72c9-4a07-977b-66ebaf27e353.jpeg",
                                "flags": [],
                                "derived": [
                                    {
                                        "name": "thumbnail",
                                        "url": "https://imgcdn.bokun.tools/ca785831-72c9-4a07-977b-66ebaf27e353.jpeg?w=80&h=80&mode=crop",
                                        "cleanUrl": "https://imgcdn.bokun.tools/ca785831-72c9-4a07-977b-66ebaf27e353.jpeg?w=80&h=80&mode=crop"
                                    },
                                    {
                                        "name": "preview",
                                        "url": "https://imgcdn.bokun.tools/ca785831-72c9-4a07-977b-66ebaf27e353.jpeg?w=300&h=300",
                                        "cleanUrl": "https://imgcdn.bokun.tools/ca785831-72c9-4a07-977b-66ebaf27e353.jpeg?w=300&h=300"
                                    },
                                    {
                                        "name": "large",
                                        "url": "https://imgcdn.bokun.tools/ca785831-72c9-4a07-977b-66ebaf27e353.jpeg?w=660&h=660",
                                        "cleanUrl": "https://imgcdn.bokun.tools/ca785831-72c9-4a07-977b-66ebaf27e353.jpeg?w=660&h=660"
                                    }
                                ]
                            },
                            "vendor": {
                                "id": 7891,
                                "title": "high tide los cabos",
                                "currencyCode": "USD",
                                "countryCode": "MX",
                                "showInvoiceIdOnTicket": false,
                                "showAgentDetailsOnTicket": false,
                                "showPaymentsOnInvoice": false,
                                "companyEmailIsDefault": false
                            },
                            "isPassProduct": false,
                            "rateTitle": "KAYAK & SNORKEL AT THE ARCH",
                            "offers": []
                        },
                        "productCategory": "ACTIVITIES",
                        "productConfirmationCode": "HIG-T130781410",
                        "dates": "Fri, May 15 2026 - 9:00 AM",
                        "timestamp": 1778835600000,
                        "hasFees": false,
                        "customLineItems": [],
                        "lineItems": [
                            {
                                "id": 256080298,
                                "title": "Adult (6 - 70)",
                                "currency": "USD",
                                "unitPriceDate": 1778739642000,
                                "quantity": 2,
                                "unitPrice": 95,
                                "calculatedDiscount": 0,
                                "customDiscount": 0,
                                "calculatedDiscountAmount": 0,
                                "taxAmount": 0,
                                "taxesAsMoney": [],
                                "strikeThroughTotal": {
                                    "amount": 190,
                                    "currency": "USD"
                                },
                                "pricingCategoryId": 291078,
                                "itemBookingId": "120538_291078",
                                "costItemId": 91059988,
                                "costItemTitle": "Adult (6 - 70)",
                                "costGroupTitle": "Los Cabos Arch and Playa del Amor Tour by Glass Bottom Kayak",
                                "supportsDiscount": true,
                                "people": 2,
                                "total": 190,
                                "totalDiscountedAsMoney": {
                                    "amount": 190,
                                    "currency": "USD"
                                },
                                "discount": 0,
                                "totalDueAsMoney": {
                                    "amount": 190,
                                    "currency": "USD"
                                },
                                "totalDue": 190,
                                "unitPriceAsMoney": {
                                    "amount": 95,
                                    "currency": "USD"
                                },
                                "totalAsMoney": {
                                    "amount": 190,
                                    "currency": "USD"
                                },
                                "totalDiscounted": 190,
                                "taxAsMoney": {
                                    "amount": 0,
                                    "currency": "USD"
                                },
                                "discountedUnitPriceAsMoney": {
                                    "amount": 95,
                                    "currency": "USD"
                                },
                                "discountedUnitPrice": 95,
                                "taxAsText": "$0.00",
                                "discountAmountAsMoney": {
                                    "amount": 0,
                                    "currency": "USD"
                                },
                                "discountedUnitPriceAsText": "$95.00",
                                "unitPriceAsText": "$95.00",
                                "calculatedDiscountAmountAsMoney": {
                                    "amount": 0,
                                    "currency": "USD"
                                },
                                "discountAmountAsText": "$0.00",
                                "totalAsText": "$190.00",
                                "totalDiscountedAsText": "$190.00",
                                "totalDueAsText": "$190.00"
                            }
                        ],
                        "appliedFees": [],
                        "totalFeesAsMoney": {
                            "amount": 0,
                            "currency": "USD"
                        },
                        "totalFeesAsText": "$0.00",
                        "totalDiscountedAsMoney": {
                            "amount": 190,
                            "currency": "USD"
                        },
                        "free": false,
                        "totalDueAsMoney": {
                            "amount": 190,
                            "currency": "USD"
                        },
                        "totalAsMoney": {
                            "amount": 190,
                            "currency": "USD"
                        },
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
                        "totalTaxAsMoney": {
                            "amount": 0,
                            "currency": "USD"
                        },
                        "strikeThroughTotalAsMoney": {
                            "amount": 190,
                            "currency": "USD"
                        },
                        "excludedTaxes": false,
                        "includedTaxes": false,
                        "totalAsText": "$190.00",
                        "totalWithExcludedTaxAsMoney": {
                            "amount": 190,
                            "currency": "USD"
                        },
                        "totalDiscountedAsText": "$190.00",
                        "totalDiscountAsText": "$0.00",
                        "totalDueAsText": "$190.00",
                        "totalExcludedTaxAsText": "$0.00",
                        "totalIncludedTaxAsText": "$0.00",
                        "totalTaxAsText": "$0.00",
                        "strikeThroughTotalAsText": "$190.00"
                    }
                ],
                "payments": [],
                "appliedFees": [],
                "remainingAmountAsMoney": {
                    "amount": 190,
                    "currency": "USD"
                },
                "issuerName": "eventseeker",
                "totalDueAsMoney": {
                    "amount": 190,
                    "currency": "USD"
                },
                "totalBookingFeePercent": 0,
                "totalFeesAsMoney": {
                    "amount": 0,
                    "currency": "USD"
                },
                "invoiceNumber": "C-528763777",
                "lodgingTaxes": [],
                "totalDueWithoutExcludedTaxAsMoney": {
                    "amount": 190,
                    "currency": "USD"
                },
                "recipientName": "",
                "remainingAmountAsText": "$190.00",
                "totalBookingFeeAsMoney": {
                    "amount": 0,
                    "currency": "USD"
                },
                "totalFeesAsText": "$0.00",
                "totalDiscountedAsMoney": {
                    "amount": 190,
                    "currency": "USD"
                },
                "free": false,
                "totalAsMoney": {
                    "amount": 190,
                    "currency": "USD"
                },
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
                "totalTaxAsMoney": {
                    "amount": 0,
                    "currency": "USD"
                },
                "strikeThroughTotalAsMoney": {
                    "amount": 190,
                    "currency": "USD"
                },
                "excludedTaxes": false,
                "includedTaxes": false,
                "totalAsText": "$190.00",
                "totalWithExcludedTaxAsMoney": {
                    "amount": 190,
                    "currency": "USD"
                },
                "totalDiscountedAsText": "$190.00",
                "totalDiscountAsText": "$0.00",
                "totalDueAsText": "$190.00",
                "totalExcludedTaxAsText": "$0.00",
                "totalIncludedTaxAsText": "$0.00",
                "totalTaxAsText": "$0.00",
                "strikeThroughTotalAsText": "$190.00"
            },
            "paymentMethods": {
                "allowedMethods": [
                    "RESERVE_FOR_EXTERNAL_PAYMENT"
                ],
                "paymentProviders": []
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
                "questionId": "phoneNumber",
                "label": "Phone number",
                "dataType": "SHORT_TEXT",
                "dataFormat": "PHONE_NUMBER",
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
        ],
        "activityBookings": [
            {
                "bookingId": 130781410,
                "activityId": 120538,
                "activityTitle": "Los Cabos Arch and Playa del Amor Tour by Glass Bottom Kayak",
                "questions": [
                    {
                        "questionId": "988900",
                        "questionCode": "",
                        "label": "Could you please let us know your hotel if you need a pick up so we can give you a pick up time?",
                        "help": "",
                        "placeholder": "",
                        "dataType": "SHORT_TEXT",
                        "required": false,
                        "requiredBeforeDeparture": false,
                        "defaultValue": "",
                        "flags": [],
                        "selectFromOptions": false,
                        "selectMultiple": false
                    }
                ],
                "passengers": [
                    {
                        "bookingId": 335213628,
                        "pricingCategoryId": 291078,
                        "pricingCategoryTitle": "Adult (6 - 70)",
                        "pricingCategoryType": "ADULT",
                        "passengerDetails": [],
                        "questions": [],
                        "extras": []
                    },
                    {
                        "bookingId": 335213629,
                        "pricingCategoryId": 291078,
                        "pricingCategoryTitle": "Adult (6 - 70)",
                        "pricingCategoryType": "ADULT",
                        "passengerDetails": [],
                        "questions": [],
                        "extras": []
                    }
                ]
            }
        ]
    }
}
```

# 32. Add activity to shopping cart

**Method:** `POST`
**Path:** `/shopping-cart.json/session/{sessionId}/activity`
**Summary:** Adds one ActivityBookingRequestDto line to the cart.
**Path / query params:**

```json
{
    "sessionId": "wc-allapi-76cf80056f2c",
    "lang": "EN",
    "currency": "USD"
}
```
**Request body:**

```json
{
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
    "totalPrice": 190,
    "totalPriceInInvoiceCurrency": 190,
    "accommodationBookings": [],
    "activityBookings": [
        {
            "id": 130781410,
            "productConfirmationCode": "HIG-T130781410",
            "creationDate": 1778739627000,
            "bookingStatus": "CART",
            "totalPrice": 190,
            "includedOnCustomerInvoice": false,
            "date": 1778803200000,
            "activity": {
                "id": 120538,
                "title": "Los Cabos Arch and Playa del Amor Tour by Glass Bottom Kayak",
                "flags": [
                    "LosCabos",
                    "BajaCaliforniaSur",
                    "Kayak",
                    "Mexico",
                    "ElArco",
                    "Piedrapelicano",
                    "Playadeldivorcio",
                    "Snorkel"
                ],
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
                    "showInvoiceIdOnTicket": false,
                    "showAgentDetailsOnTicket": false,
                    "showPaymentsOnInvoice": false,
                    "companyEmailIsDefault": false
                },
                "productCategory": "ACTIVITIES",
                "durationText": "3 hours",
                "isPassProduct": false,
                "excerpt": "The Cabo San Lucas Arch is a rock formation, specifically a natural arch, in Cabo San Lucas, which is the southern tip of the Baja California Sur Peninsula.",
                "offers": [],
                "cancellationPolicy": {
                    "id": 57818,
                    "title": "Standard Viator policy",
                    "penaltyRules": [
                        {
                            "id": 71108,
                            "cutoffHours": 24,
                            "charge": 100,
                            "chargeType": "PERCENTAGE",
                            "percentage": 100
                        },
                        {
                            "id": 71107,
                            "cutoffHours": 24000,
                            "charge": 0,
                            "chargeType": "PERCENTAGE",
                            "percentage": 0
                        }
                    ],
                    "tax": null,
                    "defaultPolicy": false,
                    "policyType": "ADVANCED",
                    "simpleCutoffHours": null,
                    "policyTypeEnum": "ADVANCED"
                },
                "timezone": "America/Mazatlan"
            },
            "startTime": {
                "id": 238009,
                "label": null,
                "externalLabel": null,
                "hour": 9,
                "minute": 0,
                "overrideTimeWhenPickup": false,
                "pickupHour": 0,
                "pickupMinute": 0,
                "durationType": "H",
                "voucherPickupMsg": null,
                "externalId": null,
                "duration": 3,
                "durationMinutes": 0,
                "durationHours": 3,
                "durationDays": 0,
                "durationWeeks": 0,
                "flags": []
            },
            "rate": {
                "id": 1251952,
                "title": "KAYAK & SNORKEL AT THE ARCH",
                "description": "9:00 am\n2:00 pm",
                "index": 0,
                "rateCode": "TG1",
                "pricedPerPerson": true,
                "minPerBooking": 1,
                "maxPerBooking": 15,
                "cancellationPolicy": {
                    "id": 57818,
                    "title": "Standard Viator policy",
                    "penaltyRules": [
                        {
                            "id": 71108,
                            "cutoffHours": 24,
                            "charge": 100,
                            "chargeType": "percentage",
                            "percentage": 100
                        },
                        {
                            "id": 71107,
                            "cutoffHours": 24000,
                            "charge": 0,
                            "chargeType": "percentage",
                            "percentage": 0
                        }
                    ],
                    "tax": null,
                    "defaultPolicy": false,
                    "policyType": "ADVANCED",
                    "simpleCutoffHours": null,
                    "policyTypeEnum": "ADVANCED"
                },
                "fixedPassExpiryDate": null,
                "passValidForDays": null,
                "pickupSelectionType": "OPTIONAL",
                "pickupPricingType": "INCLUDED_IN_PRICE",
                "pickupPricedPerPerson": true,
                "dropoffSelectionType": "UNAVAILABLE",
                "dropoffPricingType": "INCLUDED_IN_PRICE",
                "dropoffPricedPerPerson": true,
                "extraConfigs": [],
                "startTimeIds": [
                    238009,
                    238010
                ],
                "allStartTimes": false,
                "tieredPricingEnabled": false,
                "tiers": [],
                "pricingCategoryIds": [
                    291078
                ],
                "allPricingCategories": true,
                "details": [],
                "textItems": [
                    {
                        "id": 1251952,
                        "created": [
                            2026,
                            5,
                            14,
                            6,
                            20,
                            27,
                            686771672
                        ],
                        "language": "en_GB",
                        "title": "KAYAK & SNORKEL AT THE ARCH",
                        "activityRateId": 1251952,
                        "description": "9:00 am\n2:00 pm"
                    }
                ]
            },
            "flexible": false,
            "activityPrice": 0,
            "extrasPrice": 0,
            "pickup": false,
            "dropoff": false,
            "dateString": "Fri, May 15 2026 - 9:00 AM",
            "pickupPrice": 0,
            "dropoffPrice": 0,
            "maxBookableCount": 13,
            "unlimitedAvailability": false,
            "firstLineItemDiscount": 0,
            "pricingCategoryBookings": [
                {
                    "id": 335213628,
                    "pricingCategoryId": 291078,
                    "pricingCategory": {
                        "id": 291078,
                        "title": "Adult (6 - 70)",
                        "ticketCategory": "ADULT",
                        "occupancy": 1,
                        "groupSize": 1,
                        "ageQualified": true,
                        "minAge": 6,
                        "maxAge": 70,
                        "dependent": false,
                        "masterCategoryId": null,
                        "maxPerMaster": 0,
                        "sumDependentCategories": false,
                        "maxDependentSum": 0,
                        "internalUseOnly": false,
                        "flags": [],
                        "defaultCategory": false,
                        "fullTitle": "Adult (6 - 70) (6 - 70)"
                    },
                    "leadPassenger": false,
                    "age": 0,
                    "bookingAnswers": [],
                    "bookedTitle": "Adult (6 - 70)",
                    "occupancy": 1,
                    "quantity": 1,
                    "extras": [],
                    "answers": [],
                    "flags": []
                },
                {
                    "id": 335213629,
                    "pricingCategoryId": 291078,
                    "pricingCategory": {
                        "id": 291078,
                        "title": "Adult (6 - 70)",
                        "ticketCategory": "ADULT",
                        "occupancy": 1,
                        "groupSize": 1,
                        "ageQualified": true,
                        "minAge": 6,
                        "maxAge": 70,
                        "dependent": false,
                        "masterCategoryId": null,
                        "maxPerMaster": 0,
                        "sumDependentCategories": false,
                        "maxDependentSum": 0,
                        "internalUseOnly": false,
                        "flags": [],
                        "defaultCategory": false,
                        "fullTitle": "Adult (6 - 70) (6 - 70)"
                    },
                    "leadPassenger": false,
                    "age": 0,
                    "bookingAnswers": [],
                    "bookedTitle": "Adult (6 - 70)",
                    "occupancy": 1,
                    "quantity": 1,
                    "extras": [],
                    "answers": [],
                    "flags": []
                }
            ],
            "extraBookings": []
        }
    ],
    "routeBookings": [],
    "giftCardBookings": [],
    "promoCode": null,
    "giftCard": null,
    "customerInvoice": {
        "id": 528763710,
        "issueDate": 1778739623000,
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
                "id": 246283863,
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
                        "id": 256080279,
                        "title": "Adult (6 - 70)",
                        "currency": "USD",
                        "unitPriceDate": 1778739627000,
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
                        "discount": 0,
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
                        "totalDiscountedAsText": "$190.00",
                        "totalDueAsText": "$190.00",
                        "totalAsText": "$190.00"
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
                "totalDueAsMoney": {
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
                "totalDiscountedAsText": "$190.00",
                "totalDiscountAsText": "$0.00",
                "totalDueAsText": "$190.00",
                "totalExcludedTaxAsText": "$0.00",
                "totalIncludedTaxAsText": "$0.00",
                "totalTaxAsText": "$0.00",
                "strikeThroughTotalAsText": "$190.00",
                "totalAsText": "$190.00",
                "totalWithExcludedTaxAsMoney": {
                    "amount": 190,
                    "currency": "USD"
                }
            }
        ],
        "payments": [],
        "appliedFees": [],
        "issuerName": "eventseeker",
        "totalDueAsMoney": {
            "amount": 190,
            "currency": "USD"
        },
        "lodgingTaxes": [],
        "totalBookingFeePercent": 0,
        "totalFeesAsMoney": {
            "amount": 0,
            "currency": "USD"
        },
        "invoiceNumber": "C-528763710",
        "totalDueWithoutExcludedTaxAsMoney": {
            "amount": 190,
            "currency": "USD"
        },
        "recipientName": "",
        "totalFeesAsText": "$0.00",
        "totalBookingFeeAsMoney": {
            "amount": 0,
            "currency": "USD"
        },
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
        "totalDiscountedAsText": "$190.00",
        "totalDiscountAsText": "$0.00",
        "totalDueAsText": "$190.00",
        "totalExcludedTaxAsText": "$0.00",
        "totalIncludedTaxAsText": "$0.00",
        "totalTaxAsText": "$0.00",
        "strikeThroughTotalAsText": "$190.00",
        "totalAsText": "$190.00",
        "totalWithExcludedTaxAsMoney": {
            "amount": 190,
            "currency": "USD"
        }
    },
    "customerInvoiceInInvoiceCurrency": null,
    "singleAllowedCurrency": "USD",
    "reservationTimeoutDefined": true,
    "reservationTimeout": 60,
    "size": 1
}
```

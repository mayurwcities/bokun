# 18. Activity upcoming availabilities

**Method:** `GET`
**Path:** `/activity.json/{id}/upcoming-availabilities/{max}`
**Summary:** Next N upcoming slots — handy for product page.
**Path / query params:**

```json
{
    "id": 1082449,
    "max": 5,
    "lang": "EN",
    "includeSoldOut": false
}
```

**Response status:** `200`

**Response body:**

```json
[
    {
        "id": "4373494_20260515",
        "activityId": 1082449,
        "activityTitle": "Great Ocean Road 12 apostles PRIVATE Luxury Tour 5 PAX all incl.",
        "activityOwnerId": 125987,
        "activityOwnerTitle": "AR TOURS",
        "startTime": "06:30",
        "startTimeId": 4373494,
        "startTimeLabel": null,
        "flexible": false,
        "date": 1778803200000,
        "localizedDate": "Fri 15.May'26",
        "availabilityCount": 10,
        "bookedParticipants": 0,
        "minParticipants": 1,
        "minParticipantsToBookNow": 1,
        "productGroupId": null,
        "recurrenceId": 10163636,
        "pickupAllotment": false,
        "pickupAvailabilityCount": 999,
        "unlimitedAvailability": false,
        "defaultRateId": 2121346,
        "rates": [
            {
                "id": 2121346,
                "title": "Main attractions incl pickup",
                "description": "Cover all main attractions - reverse tour - hotel pickup - ocean drive via great ocean road incl. 12 apostles -national parks",
                "index": 2,
                "rateCode": "TG7",
                "pricedPerPerson": true,
                "minPerBooking": 1,
                "maxPerBooking": null,
                "cancellationPolicy": {
                    "id": 240284,
                    "title": "Standard Viator policy",
                    "penaltyRules": [
                        {
                            "id": 249517,
                            "cutoffHours": 24,
                            "charge": 100,
                            "chargeType": "percentage",
                            "percentage": 100
                        },
                        {
                            "id": 249516,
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
                    4373494,
                    4269478
                ],
                "allStartTimes": false,
                "tieredPricingEnabled": false,
                "tiers": [],
                "pricingCategoryIds": [
                    1048795,
                    1163120,
                    1174370
                ],
                "allPricingCategories": true,
                "details": [],
                "textItems": [
                    {
                        "id": 2121346,
                        "created": [
                            2026,
                            5,
                            14,
                            6,
                            20,
                            17,
                            35502423
                        ],
                        "language": "en_GB",
                        "title": "Main attractions incl pickup",
                        "activityRateId": 2121346,
                        "description": "Cover all main attractions - reverse tour - hotel pickup - ocean drive via great ocean road incl. 12 apostles -national parks"
                    }
                ]
            }
        ],
        "pricesByRate": [
            {
                "activityRateId": 2121345,
                "pricePerCategoryUnit": [
                    {
                        "id": 1163120,
                        "amount": {
                            "amount": 870.28,
                            "currency": "USD"
                        },
                        "minParticipantsRequired": 1
                    }
                ],
                "extraPricePerUnit": [],
                "extraPricePerCategoryUnit": []
            },
            {
                "activityRateId": 2268986,
                "pricePerCategoryUnit": [
                    {
                        "id": 1163120,
                        "amount": {
                            "amount": 1451.68,
                            "currency": "USD"
                        },
                        "minParticipantsRequired": 1
                    }
                ],
                "extraPricePerUnit": [],
                "extraPricePerCategoryUnit": []
            },
            {
                "activityRateId": 2121346,
                "pricePerCategoryUnit": [
                    {
                        "id": 1163120,
                        "amount": {
                            "amount": 579.95,
                            "currency": "USD"
                        },
                        "minParticipantsRequired": 1
                    }
                ],
                "extraPricePerUnit": [],
                "extraPricePerCategoryUnit": []
            }
        ],
        "comboActivity": false,
        "comboStartTimes": [],
        "flags": [],
        "defaultPrice": null,
        "pricesByCategory": [],
        "pickupPrice": null,
        "pickupPricesByCategory": [],
        "dropoffPrice": null,
        "dropoffPricesByCategory": [],
        "extraPrices": [],
        "guidedLanguages": [
            "en"
        ],
        "unavailable": false,
        "pickupSoldOut": false,
        "soldOut": false
    },
    {
        "id": "4269477_20260515",
        "activityId": 1082449,
        "activityTitle": "Great Ocean Road 12 apostles PRIVATE Luxury Tour 5 PAX all incl.",
        "activityOwnerId": 125987,
        "activityOwnerTitle": "AR TOURS",
        "startTime": "06:50",
        "startTimeId": 4269477,
        "startTimeLabel": null,
        "flexible": false,
        "date": 1778803200000,
        "localizedDate": "Fri 15.May'26",
        "availabilityCount": 10,
        "bookedParticipants": 0,
        "minParticipants": 1,
        "minParticipantsToBookNow": 1,
        "productGroupId": null,
        "recurrenceId": 10163636,
        "pickupAllotment": false,
        "pickupAvailabilityCount": 999,
        "unlimitedAvailability": false,
        "defaultRateId": null,
        "rates": [],
        "pricesByRate": [
            {
                "activityRateId": 2121345,
                "pricePerCategoryUnit": [
                    {
                        "id": 1163120,
                        "amount": {
                            "amount": 870.28,
                            "currency": "USD"
                        },
                        "minParticipantsRequired": 1
                    }
                ],
                "extraPricePerUnit": [],
                "extraPricePerCategoryUnit": []
            },
            {
                "activityRateId": 2268986,
                "pricePerCategoryUnit": [
                    {
                        "id": 1163120,
                        "amount": {
                            "amount": 1451.68,
                            "currency": "USD"
                        },
                        "minParticipantsRequired": 1
                    }
                ],
                "extraPricePerUnit": [],
                "extraPricePerCategoryUnit": []
            },
            {
                "activityRateId": 2121346,
                "pricePerCategoryUnit": [
                    {
                        "id": 1163120,
                        "amount": {
                            "amount": 579.95,
                            "currency": "USD"
                        },
                        "minParticipantsRequired": 1
                    }
                ],
                "extraPricePerUnit": [],
                "extraPricePerCategoryUnit": []
            }
        ],
        "comboActivity": false,
        "comboStartTimes": [],
        "flags": [],
        "defaultPrice": null,
        "pricesByCategory": [],
        "pickupPrice": null,
        "pickupPricesByCategory": [],
        "dropoffPrice": null,
        "dropoffPricesByCategory": [],
        "extraPrices": [],
        "guidedLanguages": [
            "en"
        ],
        "unavailable": false,
        "pickupSoldOut": false,
        "soldOut": false
    },
    {
        "id": "4271640_20260515",
        "activityId": 1082449,
        "activityTitle": "Great Ocean Road 12 apostles PRIVATE Luxury Tour 5 PAX all incl.",
        "activityOwnerId": 125987,
        "activityOwnerTitle": "AR TOURS",
        "startTime": "06:51",
        "startTimeId": 4271640,
        "startTimeLabel": "",
        "flexible": false,
        "date": 1778803200000,
        "localizedDate": "Fri 15.May'26",
        "availabilityCount": 10,
        "bookedParticipants": 0,
        "minParticipants": 1,
        "minParticipantsToBookNow": 1,
        "productGroupId": null,
        "recurrenceId": 10163636,
        "pickupAllotment": false,
        "pickupAvailabilityCount": 999,
        "unlimitedAvailability": false,
        "defaultRateId": null,
        "rates": [],
        "pricesByRate": [
            {
                "activityRateId": 2121345,
                "pricePerCategoryUnit": [
                    {
                        "id": 1163120,
                        "amount": {
                            "amount": 870.28,
                            "currency": "USD"
                        },
                        "minParticipantsRequired": 1
                    }
                ],
                "extraPricePerUnit": [],
                "extraPricePerCategoryUnit": []
            },
            {
                "activityRateId": 2268986,
                "pricePerCategoryUnit": [
                    {
                        "id": 1163120,
                        "amount": {
                            "amount": 1451.68,
                            "currency": "USD"
                        },
                        "minParticipantsRequired": 1
                    }
                ],
                "extraPricePerUnit": [],
                "extraPricePerCategoryUnit": []
            },
            {
                "activityRateId": 2121346,
                "pricePerCategoryUnit": [
                    {
                        "id": 1163120,
                        "amount": {
                            "amount": 579.95,
                            "currency": "USD"
                        },
                        "minParticipantsRequired": 1
                    }
                ],
                "extraPricePerUnit": [],
                "extraPricePerCategoryUnit": []
            }
        ],
        "comboActivity": false,
        "comboStartTimes": [],
        "flags": [],
        "defaultPrice": null,
        "pricesByCategory": [],
        "pickupPrice": null,
        "pickupPricesByCategory": [],
        "dropoffPrice": null,
        "dropoffPricesByCategory": [],
        "extraPrices": [],
        "guidedLanguages": [
            "en"
        ],
        "unavailable": false,
        "pickupSoldOut": false,
        "soldOut": false
    },
    {
        "id": "4271643_20260515",
        "activityId": 1082449,
        "activityTitle": "Great Ocean Road 12 apostles PRIVATE Luxury Tour 5 PAX all incl.",
        "activityOwnerId": 125987,
        "activityOwnerTitle": "AR TOURS",
        "startTime": "06:51",
        "startTimeId": 4271643,
        "startTimeLabel": null,
        "flexible": false,
        "date": 1778803200000,
        "localizedDate": "Fri 15.May'26",
        "availabilityCount": 10,
        "bookedParticipants": 0,
        "minParticipants": 1,
        "minParticipantsToBookNow": 1,
        "productGroupId": null,
        "recurrenceId": 10163636,
        "pickupAllotment": false,
        "pickupAvailabilityCount": 999,
        "unlimitedAvailability": false,
        "defaultRateId": null,
        "rates": [],
        "pricesByRate": [
            {
                "activityRateId": 2121345,
                "pricePerCategoryUnit": [
                    {
                        "id": 1163120,
                        "amount": {
                            "amount": 870.28,
                            "currency": "USD"
                        },
                        "minParticipantsRequired": 1
                    }
                ],
                "extraPricePerUnit": [],
                "extraPricePerCategoryUnit": []
            },
            {
                "activityRateId": 2268986,
                "pricePerCategoryUnit": [
                    {
                        "id": 1163120,
                        "amount": {
                            "amount": 1451.68,
                            "currency": "USD"
                        },
                        "minParticipantsRequired": 1
                    }
                ],
                "extraPricePerUnit": [],
                "extraPricePerCategoryUnit": []
            },
            {
                "activityRateId": 2121346,
                "pricePerCategoryUnit": [
                    {
                        "id": 1163120,
                        "amount": {
                            "amount": 579.95,
                            "currency": "USD"
                        },
                        "minParticipantsRequired": 1
                    }
                ],
                "extraPricePerUnit": [],
                "extraPricePerCategoryUnit": []
            }
        ],
        "comboActivity": false,
        "comboStartTimes": [],
        "flags": [],
        "defaultPrice": null,
        "pricesByCategory": [],
        "pickupPrice": null,
        "pickupPricesByCategory": [],
        "dropoffPrice": null,
        "dropoffPricesByCategory": [],
        "extraPrices": [],
        "guidedLanguages": [
            "en"
        ],
        "unavailable": false,
        "pickupSoldOut": false,
        "soldOut": false
    },
    {
        "id": "4271646_20260515",
        "activityId": 1082449,
        "activityTitle": "Great Ocean Road 12 apostles PRIVATE Luxury Tour 5 PAX all incl.",
        "activityOwnerId": 125987,
        "activityOwnerTitle": "AR TOURS",
        "startTime": "06:52",
        "startTimeId": 4271646,
        "startTimeLabel": null,
        "flexible": false,
        "date": 1778803200000,
        "localizedDate": "Fri 15.May'26",
        "availabilityCount": 10,
        "bookedParticipants": 0,
        "minParticipants": 1,
        "minParticipantsToBookNow": 1,
        "productGroupId": null,
        "recurrenceId": 10163636,
        "pickupAllotment": false,
        "pickupAvailabilityCount": 999,
        "unlimitedAvailability": false,
        "defaultRateId": null,
        "rates": [],
        "pricesByRate": [
            {
                "activityRateId": 2121345,
                "pricePerCategoryUnit": [
                    {
                        "id": 1163120,
                        "amount": {
                            "amount": 870.28,
                            "currency": "USD"
                        },
                        "minParticipantsRequired": 1
                    }
                ],
                "extraPricePerUnit": [],
                "extraPricePerCategoryUnit": []
            },
            {
                "activityRateId": 2268986,
                "pricePerCategoryUnit": [
                    {
                        "id": 1163120,
                        "amount": {
                            "amount": 1451.68,
                            "currency": "USD"
                        },
                        "minParticipantsRequired": 1
                    }
                ],
                "extraPricePerUnit": [],
                "extraPricePerCategoryUnit": []
            },
            {
                "activityRateId": 2121346,
                "pricePerCategoryUnit": [
                    {
                        "id": 1163120,
                        "amount": {
                            "amount": 579.95,
                            "currency": "USD"
                        },
                        "minParticipantsRequired": 1
                    }
                ],
                "extraPricePerUnit": [],
                "extraPricePerCategoryUnit": []
            }
        ],
        "comboActivity": false,
        "comboStartTimes": [],
        "flags": [],
        "defaultPrice": null,
        "pricesByCategory": [],
        "pickupPrice": null,
        "pickupPricesByCategory": [],
        "dropoffPrice": null,
        "dropoffPricesByCategory": [],
        "extraPrices": [],
        "guidedLanguages": [
            "en"
        ],
        "unavailable": false,
        "pickupSoldOut": false,
        "soldOut": false
    }
]
```

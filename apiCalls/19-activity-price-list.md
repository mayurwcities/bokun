# 19. Activity price list

**Method:** `GET`
**Path:** `/activity.json/{id}/price-list`
**Summary:** Full price grid by date range / rate / pricing category.
**Path / query params:**

```json
{
    "id": 1082449,
    "currency": "USD"
}
```

**Response status:** `200`

**Response body:**

```json
{
    "activityId": 1082449,
    "isPriceConverted": true,
    "conversionRate": 0.73,
    "defaultCurrency": "AUD",
    "pricesByDateRange": [
        {
            "from": "2026-11-02",
            "to": "2026-11-06",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 870.28,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                }
            ]
        },
        {
            "from": "2026-05-14",
            "to": "2026-05-15",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 870.28,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                }
            ]
        },
        {
            "from": "2026-11-28",
            "to": "2026-11-29",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1125.05,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                }
            ]
        },
        {
            "from": "2026-09-28",
            "to": "2026-10-02",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 870.28,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                }
            ]
        },
        {
            "from": "2026-06-15",
            "to": "2026-06-19",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 870.28,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                }
            ]
        },
        {
            "from": "2026-07-27",
            "to": "2026-07-31",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 870.28,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                }
            ]
        },
        {
            "from": "2027-04-10",
            "to": "2027-04-11",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1125.05,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                }
            ]
        },
        {
            "from": "2026-12-07",
            "to": "2026-12-11",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 870.28,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                }
            ]
        },
        {
            "from": "2027-01-04",
            "to": "2027-01-08",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 870.28,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                }
            ]
        },
        {
            "from": "2027-05-03",
            "to": "2027-05-07",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 870.28,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                }
            ]
        },
        {
            "from": "2027-05-10",
            "to": "2027-05-14",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 870.28,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                }
            ]
        },
        {
            "from": "2027-01-11",
            "to": "2027-01-15",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 870.28,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                }
            ]
        },
        {
            "from": "2026-10-26",
            "to": "2026-10-30",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 870.28,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                }
            ]
        },
        {
            "from": "2026-11-09",
            "to": "2026-11-13",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 870.28,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                }
            ]
        },
        {
            "from": "2026-12-14",
            "to": "2026-12-18",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 870.28,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                }
            ]
        },
        {
            "from": "2026-10-19",
            "to": "2026-10-23",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 870.28,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                }
            ]
        },
        {
            "from": "2026-08-24",
            "to": "2026-08-28",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 870.28,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                }
            ]
        },
        {
            "from": "2026-06-22",
            "to": "2026-06-26",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 870.28,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                }
            ]
        },
        {
            "from": "2026-08-01",
            "to": "2026-08-02",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1125.05,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                }
            ]
        },
        {
            "from": "2027-04-26",
            "to": "2027-04-30",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 870.28,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                }
            ]
        },
        {
            "from": "2026-09-05",
            "to": "2026-09-06",
            "rates": [
                {
                    "rateId": 2121346,
                    "title": "Main attractions incl pickup",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 579.95,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2121345,
                    "title": "Great Ocean Road PRIVATE LUXURY Tour Reverse 5px Hotel Pick &drop",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1125.05,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
                            "tieredPrices": [],
                            "extras": []
                        }
                    ],
                    "extras": []
                },
                {
                    "rateId": 2268986,
                    "title": "Large Group ",
                    "passengers": [
                        {
                            "pricingCategoryId": 1163120,
                            "title": "GROUP",
                            "ticketCategory": "GROUP",
                            "price": {
                                "currency": "USD",
                                "amount": 1451.68,
                                "ofWhichTax": 0,
                                "converted": true,
                                "conversionRate": 0.73,
                                "inferred": true
                            },
      

... [TRUNCATED — original 300502 bytes]
```

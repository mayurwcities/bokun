# 39. Questions for shopping cart

**Method:** `GET`
**Path:** `/question.json/shopping-cart/{sessionId}`
**Summary:** Returns required main-contact + per-product + per-passenger question specs.
**Path / query params:**

```json
{
    "sessionId": "wc-allapi-76cf80056f2c",
    "lang": "EN"
}
```

**Response status:** `200`

**Response body:**

```json
{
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
```

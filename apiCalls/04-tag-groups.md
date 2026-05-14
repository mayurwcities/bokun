# 4. Tag groups

**Method:** `GET`
**Path:** `/tag.json/groups`
**Summary:** List all tag groups available across products.

**Response status:** `200`

**Response body:**

```json
[
    {
        "id": 1,
        "title": "Accepted credit cards",
        "flags": [],
        "tags": [
            {
                "id": 1,
                "groupId": 1,
                "title": "American Express",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 2,
                "groupId": 1,
                "title": "Euro/Mastercard",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 3,
                "groupId": 1,
                "title": "Maestro",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 4,
                "groupId": 1,
                "title": "VISA",
                "exclusive": false,
                "flags": []
            }
        ],
        "group": true,
        "facetName": "tagGroup1",
        "exclusive": false,
        "sharedWithSuppliers": false,
        "productCategory": "ACCOMMODATION",
        "subCategory": "NONE"
    },
    {
        "id": 2,
        "title": "Family",
        "flags": [],
        "tags": [
            {
                "id": 5,
                "groupId": 2,
                "title": "Children welcome",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 6,
                "groupId": 2,
                "title": "Pets allowed",
                "exclusive": false,
                "flags": []
            }
        ],
        "group": true,
        "facetName": "tagGroup2",
        "exclusive": false,
        "sharedWithSuppliers": false,
        "productCategory": "ACCOMMODATION",
        "subCategory": "NONE"
    },
    {
        "id": 3,
        "title": "Accessibility",
        "flags": [],
        "tags": [
            {
                "id": 7,
                "groupId": 3,
                "title": "Elevator",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 8,
                "groupId": 3,
                "title": "Facilities for disabled guests",
                "exclusive": false,
                "flags": []
            }
        ],
        "group": true,
        "facetName": "tagGroup3",
        "exclusive": false,
        "sharedWithSuppliers": false,
        "productCategory": "ACCOMMODATION",
        "subCategory": "NONE"
    },
    {
        "id": 4,
        "title": "Internet",
        "flags": [],
        "tags": [
            {
                "id": 11,
                "groupId": 4,
                "title": "Computer station",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 9,
                "groupId": 4,
                "title": "Free internet access",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 10,
                "groupId": 4,
                "title": "Wireless internet access",
                "exclusive": false,
                "flags": []
            }
        ],
        "group": true,
        "facetName": "tagGroup4",
        "exclusive": false,
        "sharedWithSuppliers": false,
        "productCategory": "ACCOMMODATION",
        "subCategory": "NONE"
    },
    {
        "id": 5,
        "title": "Accommodation facilities",
        "flags": [],
        "tags": [
            {
                "id": 25,
                "groupId": 5,
                "title": "24 hour front desk",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 18,
                "groupId": 5,
                "title": "Bar / Lounge",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 803,
                "groupId": 5,
                "title": "Bicycle hire",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 804,
                "groupId": 5,
                "title": "Boat hire",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 20,
                "groupId": 5,
                "title": "Breakfast available",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 30,
                "groupId": 5,
                "title": "Business center",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 32,
                "groupId": 5,
                "title": "Cribs (infant beds) available",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 23,
                "groupId": 5,
                "title": "Daily housekeeping",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 29,
                "groupId": 5,
                "title": "Dry cleaning",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 21,
                "groupId": 5,
                "title": "Extra beds available",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 12,
                "groupId": 5,
                "title": "Fitness center",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 1129,
                "groupId": 5,
                "title": "Hot tub",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 22,
                "groupId": 5,
                "title": "Hypo-allergenic bedding available",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 15,
                "groupId": 5,
                "title": "Laundry",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 26,
                "groupId": 5,
                "title": "Luggage storage",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 24,
                "groupId": 5,
                "title": "Parking",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 17,
                "groupId": 5,
                "title": "Premium TV",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 19,
                "groupId": 5,
                "title": "Restaurant",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 31,
                "groupId": 5,
                "title": "Room Service",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 27,
                "groupId": 5,
                "title": "Safety deposit box",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 1128,
                "groupId": 5,
                "title": "Sauna",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 28,
                "groupId": 5,
                "title": "Soundproofed rooms",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 13,
                "groupId": 5,
                "title": "Spa",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 14,
                "groupId": 5,
                "title": "Swimming pool",
                "exclusive": false,
                "flags": []
            }
        ],
        "group": true,
        "facetName": "tagGroup5",
        "exclusive": false,
        "sharedWithSuppliers": false,
        "productCategory": "ACCOMMODATION",
        "subCategory": "NONE"
    },
    {
        "id": 6,
        "title": "Room / Apartment facilities",
        "flags": [],
        "tags": [
            {
                "id": 34,
                "groupId": 6,
                "title": "Air conditioning",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 36,
                "groupId": 6,
                "title": "Balcony",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 41,
                "groupId": 6,
                "title": "Bath",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 42,
                "groupId": 6,
                "title": "Bathrobe",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 1127,
                "groupId": 6,
                "title": "Blackout curtain",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 49,
                "groupId": 6,
                "title": "Disabled access",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 797,
                "groupId": 6,
                "title": "Dish Washer",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 796,
                "groupId": 6,
                "title": "Dry Cleaning",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 799,
                "groupId": 6,
                "title": "Freezer",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 1125,
                "groupId": 6,
                "title": "Fridge",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 46,
                "groupId": 6,
                "title": "Hair dryer",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 1126,
                "groupId": 6,
                "title": "Handbasin",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 802,
                "groupId": 6,
                "title": "Hot tub",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 800,
                "groupId": 6,
                "title": "Hot water",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 37,
                "groupId": 6,
                "title": "Kitchen",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 798,
                "groupId": 6,
                "title": "Microwave",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 43,
                "groupId": 6,
                "title": "Minibar",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 35,
                "groupId": 6,
                "title": "Non-smoking",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 794,
                "groupId": 6,
                "title": "Pets allowed",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 38,
                "groupId": 6,
                "title": "Private bathroom",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 801,
                "groupId": 6,
                "title": "Sauna",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 39,
                "groupId": 6,
                "title": "Shower",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 33,
                "groupId": 6,
                "title": "Soundproofed",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 44,
                "groupId": 6,
                "title": "TV",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 45,
                "groupId": 6,
                "title": "Tea/coffee maker",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 40,
                "groupId": 6,
                "title": "Toilet",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 47,
                "groupId": 6,
                "title": "WIFI",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 795,
                "groupId": 6,
                "title": "Washing machine",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 48,
                "groupId": 6,
                "title": "Wired internet",
                "exclusive": false,
                "flags": []
            }
        ],
        "group": true,
        "facetName": "tagGroup6",
        "exclusive": false,
        "sharedWithSuppliers": false,
        "productCategory": "ACCOMMODATION",
        "subCategory": "ITEM"
    },
    {
        "id": 10,
        "title": "Activity type",
        "flags": [],
        "tags": [
            {
                "id": 86,
                "groupId": 10,
                "title": "ATV / Quads",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 80,
                "groupId": 10,
                "title": "Biking",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 97,
                "groupId": 10,
                "title": "Bird watching",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 87,
                "groupId": 10,
                "title": "Canoeing",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 792,
                "groupId": 10,
                "title": "Cat Boarding",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 791,
                "groupId": 10,
                "title": "Cat Skiing",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 82,
                "groupId": 10,
                "title": "Caving",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 92,
                "groupId": 10,
                "title": "Climbing",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 88,
                "groupId": 10,
                "title": "Diving",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 78,
                "groupId": 10,
                "title": "Glacier hiking",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 793,
                "groupId": 10,
                "title": "Heli Skiing",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 81,
                "groupId": 10,
                "title": "Hiking",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 93,
                "groupId": 10,
                "title": "Horseback riding",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 90,
                "groupId": 10,
                "title": "Ice climbing",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 644,
                "groupId": 10,
                "title": "Jet boating",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 83,
                "groupId": 10,
                "title": "Kayaking",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 91,
                "groupId": 10,
                "title": "Mountain biking",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 101,
                "groupId": 10,
                "title": "Northern lights",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 77,
                "groupId": 10,
                "title": "Rafting",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 100,
                "groupId": 10,
                "title": "Sailing",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 99,
                "groupId": 10,
                "title": "Sea angling",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 96,
                "groupId": 10,
                "title": "Seal watching",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 98,
                "groupId": 10,
                "title": "Sightseeing",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 790,
                "groupId": 10,
                "title": "Skiing",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 79,
                "groupId": 10,
                "title": "Snorkeling",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 84,
                "groupId": 10,
                "title": "Snowmobile",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 786,
                "groupId": 10,
                "title": "Stand Up Paddle Boarding",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 85,
                "groupId": 10,
                "title": "Super jeeps",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 94,
                "groupId": 10,
                "title": "Surfing",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 89,
                "groupId": 10,
                "title": "Trekking",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 95,
                "groupId": 10,
                "title": "Whale watching",
                "exclusive": false,
                "flags": []
            }
        ],
        "group": true,
        "facetName": "tagGroup10",
        "exclusive": false,
        "sharedWithSuppliers": false,
        "productCategory": "ACTIVITIES",
        "subCategory": "NONE"
    },
    {
        "id": 12,
        "title": "Car type",
        "flags": [],
        "tags": [
            {
                "id": 102,
                "groupId": 12,
                "title": "4 Seater",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 103,
                "groupId": 12,
                "title": "4x4",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 104,
                "groupId": 12,
                "title": "7 Seater",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 105,
                "groupId": 12,
                "title": "8 Seater",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 106,
                "groupId": 12,
                "title": "Eco",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 107,
                "groupId": 12,
                "title": "Extra Small",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 108,
                "groupId": 12,
                "title": "Large SUV",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 109,
                "groupId": 12,
                "title": "Luxury",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 110,
                "groupId": 12,
                "title": "Medium",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 111,
                "groupId": 12,
                "title": "Medium SUV",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 112,
                "groupId": 12,
                "title": "Small",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 113,
                "groupId": 12,
                "title": "Small SUV",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 114,
                "groupId": 12,
                "title": "Van",
                "exclusive": false,
                "flags": []
            }
        ],
        "group": true,
        "facetName": "tagGroup12",
        "exclusive": false,
        "sharedWithSuppliers": false,
        "productCategory": "CAR_RENTALS",
        "subCategory": "ITEM"
    },
    {
        "id": 148,
        "title": "Accommodation type",
        "flags": [],
        "tags": [
            {
                "id": 740,
                "groupId": 148,
                "title": "Bed and breakfast",
                "facetName": "",
                "exclusive": false,
                "flags": [
                    "HOTEL",
                    " \tHOSTEL",
                    " \tBED_AND_BREAKFAST",
                    " \tLODGE",
                    " \tCAMPING"
                ]
            },
            {
                "id": 742,
                "groupId": 148,
                "title": "Camping",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 739,
                "groupId": 148,
                "title": "Hostel",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 738,
                "groupId": 148,
                "title": "Hotel",
                "facetName": "",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 741,
                "groupId": 148,
                "title": "Lodge",
                "facetName": "",
                "exclusive": false,
                "flags": []
            }
        ],
        "group": true,
        "facetName": "tagGroup148",
        "exclusive": false,
        "sharedWithSuppliers": false,
        "productCategory": "ACCOMMODATION",
        "subCategory": "NONE"
    },
    {
        "id": 742,
        "title": "Camping",
        "flags": [],
        "tags": [
            {
                "id": 70,
                "groupId": 148,
                "parentTagId": 742,
                "title": "BBQ facilities",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 68,
                "groupId": 148,
                "parentTagId": 742,
                "title": "Cold water",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 65,
                "groupId": 148,
                "parentTagId": 742,
                "title": "Dump station",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 62,
                "groupId": 148,
                "parentTagId": 742,
                "title": "Electricity",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 63,
                "groupId": 148,
                "parentTagId": 742,
                "title": "Gas",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 67,
                "groupId": 148,
                "parentTagId": 742,
                "title": "Hot water",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 64,
                "groupId": 148,
                "parentTagId": 742,
                "title": "Picnic area",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 69,
                "groupId": 148,
                "parentTagId": 742,
                "title": "Playground",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 61,
                "groupId": 148,
                "parentTagId": 742,
                "title": "Showers",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 66,
                "groupId": 148,
                "parentTagId": 742,
                "title": "Swimming pool",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 60,
                "groupId": 148,
                "parentTagId": 742,
                "title": "Toilets",
                "exclusive": false,
                "flags": []
            }
        ],
        "group": false,
        "facetName": "tag742",
        "exclusive": false,
        "sharedWithSuppliers": false,
        "subCategory": "NONE"
    },
    {
        "id": 741,
        "title": "Lodge",
        "flags": [],
        "tags": [
            {
                "id": 51,
                "groupId": 148,
                "parentTagId": 741,
                "title": "BBQ",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 53,
                "groupId": 148,
                "parentTagId": 741,
                "title": "Bath",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 59,
                "groupId": 148,
                "parentTagId": 741,
                "title": "Bedding included",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 58,
                "groupId": 148,
                "parentTagId": 741,
                "title": "CD player",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 57,
                "groupId": 148,
                "parentTagId": 741,
                "title": "DVD player",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 54,
                "groupId": 148,
                "parentTagId": 741,
                "title": "Dish washer",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 50,
                "groupId": 148,
                "parentTagId": 741,
                "title": "Hot tub",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 56,
                "groupId": 148,
                "parentTagId": 741,
                "title": "Microwave",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 52,
                "groupId": 148,
                "parentTagId": 741,
                "title": "Shower",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 55,
                "groupId": 148,
                "parentTagId": 741,
                "title": "Washing machine",
                "exclusive": false,
                "flags": []
            }
        ],
        "group": false,
        "facetName": "tag741",
        "exclusive": false,
        "sharedWithSuppliers": false,
        "subCategory": "NONE"
    },
    {
        "id": 149,
        "title": "Room type",
        "flags": [],
        "tags": [
            {
                "id": 754,
                "groupId": 149,
                "title": "Apartment",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 756,
                "groupId": 149,
                "title": "Bed in Dormitory",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 757,
                "groupId": 149,
                "title": "Bungalow",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 758,
                "groupId": 149,
                "title": "Chalet",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 1130,
                "groupId": 149,
                "title": "Cottage",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 755,
                "groupId": 149,
                "title": "Dormitory Room",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 746,
                "groupId": 149,
                "title": "Double",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 751,
                "groupId": 149,
                "title": "Family",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 760,
                "groupId": 149,
                "title": "Holiday home",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 761,
                "groupId": 149,
                "title": "Mobile home",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 750,
                "groupId": 149,
                "title": "Quadruple",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 745,
                "groupId": 149,
                "title": "Single",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 753,
                "groupId": 149,
                "title": "Studio",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 752,
                "groupId": 149,
                "title": "Suite",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 762,
                "groupId": 149,
                "title": "Tent",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 749,
                "groupId": 149,
                "title": "Triple",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 747,
                "groupId": 149,
                "title": "Twin",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 748,
                "groupId": 149,
                "title": "Twin/Double",
                "exclusive": false,
                "flags": []
            },
            {
                "id": 759,
                "groupId": 149,
                "title": "Villa",
                "exclusive": false,
                "flags": []
            }
        ],
        "group": true,
        "facetName": "tagGroup149",
        "exclusive": true,
        "sharedWithSuppliers": false,
        "productCategory": "ACCOMMODATION",
        "subCategory": "ITEM"
    }
]
```

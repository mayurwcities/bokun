# 20. Activity pickup / dropoff places

**Method:** `GET`
**Path:** `/activity.json/{id}/pickup-places`
**Summary:** Pickup / dropoff locations and their price.
**Path / query params:**

```json
{
    "id": 1082449,
    "lang": "EN",
    "currency": "USD"
}
```

**Response status:** `200`

**Response body:**

```json
{
    "pickupPlaces": [
        {
            "id": 13493977,
            "title": "1 Hotel Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "28659059",
            "location": {
                "address": "9 Maritime Place",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3008",
                "latitude": -37.822945,
                "longitude": 144.95059,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "28659059",
                "wholeAddress": "9 Maritime Place, 3008 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494013,
            "title": "Adelphi Hotel",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "256779",
            "location": {
                "address": "187 Flinders Lane, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.816265,
                "longitude": 144.96834,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "256779",
                "wholeAddress": "187 Flinders Lane, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493979,
            "title": "Adina Apartment Hotel Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "256924",
            "location": {
                "address": "189 Queen Street, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.814266,
                "longitude": 144.96017,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "256924",
                "wholeAddress": "189 Queen Street, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494000,
            "title": "Adina Apartment Hotel Melbourne Southbank",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "20309165",
            "location": {
                "address": "99 City Rd, Southbank",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3006",
                "latitude": -37.822563,
                "longitude": 144.9648,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "20309165",
                "wholeAddress": "99 City Rd, Southbank, 3006 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494037,
            "title": "Alto Hotel on Bourke",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "585734",
            "location": {
                "address": "636 Bourke Street, Unity Hall",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81644,
                "longitude": 144.95488,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "585734",
                "wholeAddress": "636 Bourke Street, Unity Hall, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494016,
            "title": "Atlantis Hotel",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "255744",
            "location": {
                "address": "300 Spencer St, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.813644,
                "longitude": 144.95187,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "255744",
                "wholeAddress": "300 Spencer St, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493992,
            "title": "Avani Melbourne Jazz Corner Residences",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "12220027",
            "location": {
                "address": "352 William Street",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.811268,
                "longitude": 144.95638,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "12220027",
                "wholeAddress": "352 William Street, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494029,
            "title": "Batman's Hill On Collins",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "255448",
            "location": {
                "address": "623 Collins St",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.819225,
                "longitude": 144.95448,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "255448",
                "wholeAddress": "623 Collins St, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493969,
            "title": "Best Western Melbourne City",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "256823",
            "location": {
                "address": "16 Spencer Street, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.82063,
                "longitude": 144.95514,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "256823",
                "wholeAddress": "16 Spencer Street, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494041,
            "title": "Brady Apartment Hotel Flinders Street",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "24186556",
            "location": {
                "address": "550 Flinders Street",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.82059,
                "longitude": 144.95602,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "24186556",
                "wholeAddress": "550 Flinders Street, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493982,
            "title": "Brady Apartment Hotel Hardware Lane",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "23535041",
            "location": {
                "address": "388 Lonsdale St",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.812428,
                "longitude": 144.96083,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "23535041",
                "wholeAddress": "388 Lonsdale St, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494002,
            "title": "BreakFree on Collins Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "256819",
            "location": {
                "address": "233 Collins St, Level 6",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81608,
                "longitude": 144.96584,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "256819",
                "wholeAddress": "233 Collins St, Level 6, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494005,
            "title": "Causeway 353 Hotel",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "1210876",
            "location": {
                "address": "353 Little Collins Street, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81577,
                "longitude": 144.96312,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "1210876",
                "wholeAddress": "353 Little Collins Street, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493971,
            "title": "Causeway Inn On The Mall",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "255409",
            "location": {
                "address": "327 Bourke St, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.814167,
                "longitude": 144.96393,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "255409",
                "wholeAddress": "327 Bourke St, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494033,
            "title": "CitiClub Hotel Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "596738",
            "location": {
                "address": "113 Queen Street, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81571,
                "longitude": 144.96103,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "596738",
                "wholeAddress": "113 Queen Street, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494026,
            "title": "City Square Motel",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "263522",
            "location": {
                "address": "67 Swanston Street, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81594,
                "longitude": 144.96655,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "263522",
                "wholeAddress": "67 Swanston Street, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493964,
            "title": "Clarion Suites Gateway",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "325659",
            "location": {
                "address": "1 William St, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.819466,
                "longitude": 144.9595,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "325659",
                "wholeAddress": "1 William St, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493967,
            "title": "Crown Metropol Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "1719031",
            "location": {
                "address": "8 Whiteman Street, Southbank",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3006",
                "latitude": -37.82574,
                "longitude": 144.95767,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "1719031",
                "wholeAddress": "8 Whiteman Street, Southbank, 3006 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494004,
            "title": "Crown Promenade Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "523930",
            "location": {
                "address": "8 Whiteman Street, Southbank",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3006",
                "latitude": -37.823788,
                "longitude": 144.95984,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "523930",
                "wholeAddress": "8 Whiteman Street, Southbank, 3006 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493962,
            "title": "Crown Towers Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "257575",
            "location": {
                "address": "8 Whiteman Street, Southbank",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3006",
                "latitude": -37.82229,
                "longitude": 144.96014,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "257575",
                "wholeAddress": "8 Whiteman Street, Southbank, 3006 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493965,
            "title": "Crowne Plaza Melbourne, an IHG Hotel",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "255387",
            "location": {
                "address": "1-5 Spencer Street, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3008",
                "latitude": -37.82197,
                "longitude": 144.9544,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "255387",
                "wholeAddress": "1-5 Spencer Street, , 3008 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494034,
            "title": "Dorsett Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "25412127",
            "location": {
                "address": "615 Little Lonsdale Street",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81397,
                "longitude": 144.95328,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "25412127",
                "wholeAddress": "615 Little Lonsdale Street, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494017,
            "title": "DoubleTree by Hilton Melbourne - Flinders Street",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "276183",
            "location": {
                "address": "270 Flinders Street, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81778,
                "longitude": 144.96536,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "276183",
                "wholeAddress": "270 Flinders Street, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494042,
            "title": "Flag Inn Batman's Hill",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "602185",
            "location": {
                "address": "66-70 Spencer Street, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.8196,
                "longitude": 144.95468,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "602185",
                "wholeAddress": "66-70 Spencer Street, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494018,
            "title": "Flinders Landing Apartments",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "545644",
            "location": {
                "address": "161 Flinders Lane, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.815968,
                "longitude": 144.96909,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "545644",
                "wholeAddress": "161 Flinders Lane, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494022,
            "title": "Grand Hotel Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "257577",
            "location": {
                "address": "33 Spencer St, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.8203,
                "longitude": 144.95439,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "257577",
                "wholeAddress": "33 Spencer St, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493963,
            "title": "Grand Hyatt Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "256833",
            "location": {
                "address": "123 Collins Street",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.815205,
                "longitude": 144.96982,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "256833",
                "wholeAddress": "123 Collins Street, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494032,
            "title": "Hilton Melbourne Little Queen Street",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "19493216",
            "location": {
                "address": "18 Little Queen St",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.814816,
                "longitude": 144.9595,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "19493216",
                "wholeAddress": "18 Little Queen St, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494007,
            "title": "Holiday Inn Express Melbourne Little Collins By IHG",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "23542240",
            "location": {
                "address": "589-599 Little Collins Street",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.817677,
                "longitude": 144.9552,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "23542240",
                "wholeAddress": "589-599 Little Collins Street, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493989,
            "title": "Holiday Inn Express Melbourne Southbank By IHG",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "17760718",
            "location": {
                "address": "35-47 City Road",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3006",
                "latitude": -37.82185,
                "longitude": 144.96667,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "17760718",
                "wholeAddress": "35-47 City Road, 3006 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494043,
            "title": "Holiday Inn Melbourne Bourke Street Mall By IHG",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "33058943",
            "location": {
                "address": "296 Little Collins Street",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.814808,
                "longitude": 144.96483,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "33058943",
                "wholeAddress": "296 Little Collins Street, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494011,
            "title": "Holiday Inn St Kilda Rd Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "255385",
            "location": {
                "address": "Corner St Kilda Road & Park Street, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "8205",
                "latitude": -37.82095,
                "longitude": 144.9684,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "255385",
                "wholeAddress": "Corner St Kilda Road & Park Street, , 8205 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494036,
            "title": "Home At Flinders",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "661588",
            "location": {
                "address": "268 Flinders St, PO Box 322",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81761,
                "longitude": 144.96564,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "661588",
                "wholeAddress": "268 Flinders St, PO Box 322, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494001,
            "title": "Hotel Indigo Melbourne on Flinders, an IHG hotel",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "25566790",
            "location": {
                "address": "575 Flinders Lane",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.82024,
                "longitude": 144.95505,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "25566790",
                "wholeAddress": "575 Flinders Lane, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493993,
            "title": "Hotel Sophia",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "624515",
            "location": {
                "address": "277 King St, Box 14116",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81363,
                "longitude": 144.95444,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "624515",
                "wholeAddress": "277 King St, Box 14116, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493999,
            "title": "Hyatt Centric Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "23651164",
            "location": {
                "address": "25 Downie St",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.82024,
                "longitude": 144.95554,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "23651164",
                "wholeAddress": "25 Downie St, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494015,
            "title": "Hyde Melbourne Place",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "27496897",
            "location": {
                "address": "130 Russell Street",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81328,
                "longitude": 144.9685,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "27496897",
                "wholeAddress": "130 Russell Street, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494009,
            "title": "ibis budget Melbourne CBD",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "734777",
            "location": {
                "address": "97-103 Elizabeth St",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.815845,
                "longitude": 144.9637,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "734777",
                "wholeAddress": "97-103 Elizabeth St, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493986,
            "title": "ibis Melbourne Central",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "15215118",
            "location": {
                "address": "399 Little Lonsdale St",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81191,
                "longitude": 144.9601,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "15215118",
                "wholeAddress": "399 Little Lonsdale St, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493975,
            "title": "ibis Styles Kingsgate Hotel",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "256837",
            "location": {
                "address": "131 King Street, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81693,
                "longitude": 144.95572,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "256837",
                "wholeAddress": "131 King Street, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493995,
            "title": "Imagine Marco",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "11964844",
            "location": {
                "address": "42-48 Balston Street, Southbank",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3006",
                "latitude": -37.826607,
                "longitude": 144.96274,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "11964844",
                "wholeAddress": "42-48 Balston Street, Southbank, 3006 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493961,
            "title": "Immigration Museum",
            "type": "OTHER",
            "askForRoomNumber": false,
            "externalId": "ChIJ1fB5g7ZC1moRIxI14Xd2bYs",
            "location": {
                "address": "400 Flinders St",
                "city": "Melbourne Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81924420000001,
                "longitude": 144.96045469999999,
                "zoomLevel": 0,
                "origin": "GOOGLE_PLACES",
                "originId": "ChIJ1fB5g7ZC1moRIxI14Xd2bYs",
                "wholeAddress": "400 Flinders St, 3000 Melbourne Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493984,
            "title": "Ink Hotel",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "17848207",
            "location": {
                "address": "167 City Road",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3006",
                "latitude": -37.824375,
                "longitude": 144.9625,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "17848207",
                "wholeAddress": "167 City Road, 3006 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494028,
            "title": "Intercontinental Melbourne By IHG",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "256838",
            "location": {
                "address": "495 Collins Street, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.818356,
                "longitude": 144.9581,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "256838",
                "wholeAddress": "495 Collins Street, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493996,
            "title": "Mantra on Little Bourke Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "256818",
            "location": {
                "address": "471 Little Bourke St, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.814365,
                "longitude": 144.95898,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "256818",
                "wholeAddress": "471 Little Bourke St, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494045,
            "title": "Mantra Southbank Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "257048",
            "location": {
                "address": "31 City Rd, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3006",
                "latitude": -37.821587,
                "longitude": 144.96684,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "257048",
                "wholeAddress": "31 City Rd, , 3006 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 14595116,
            "title": "Melbourne City",
            "type": "OTHER",
            "askForRoomNumber": false,
            "externalId": "ChIJv_FYgkNd1moRpxLuRXZURFs",
            "location": {
                "address": "",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": null,
                "latitude": -37.8100512,
                "longitude": 144.92814959999998,
                "zoomLevel": 0,
                "origin": "GOOGLE_PLACES",
                "originId": "ChIJv_FYgkNd1moRpxLuRXZURFs",
                "wholeAddress": "Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493998,
            "title": "Mercure Melbourne Southbank",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "257808",
            "location": {
                "address": "9 Riverside Quay, Southbank",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3006",
                "latitude": -37.82119,
                "longitude": 144.9652,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "257808",
                "wholeAddress": "9 Riverside Quay, Southbank, 3006 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493997,
            "title": "Mercure Welcome Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "256813",
            "location": {
                "address": "265 Little Bourke Street, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.812786,
                "longitude": 144.96466,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "256813",
                "wholeAddress": "265 Little Bourke Street, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494006,
            "title": "Metro Apartments on Bank Place",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "256927",
            "location": {
                "address": "18 Bank Pl, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81648,
                "longitude": 144.96048,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "256927",
                "wholeAddress": "18 Bank Pl, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494012,
            "title": "Movenpick Hotel Melbourne On Spencer",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "23276353",
            "location": {
                "address": "160 Spencer St",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81688,
                "longitude": 144.95605,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "23276353",
                "wholeAddress": "160 Spencer St, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494030,
            "title": "Novotel Melbourne Central",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "15215114",
            "location": {
                "address": "399 Little Lonsdale Street",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81192,
                "longitude": 144.9601,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "15215114",
                "wholeAddress": "399 Little Lonsdale Street, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493976,
            "title": "Novotel Melbourne on Collins",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "256930",
            "location": {
                "address": "270 Collins Street, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81576,
                "longitude": 144.96484,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "256930",
                "wholeAddress": "270 Collins Street, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494014,
            "title": "Oaks Melbourne On Collins Suites",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "589127",
            "location": {
                "address": "480 Collins St, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.817642,
                "longitude": 144.95784,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "589127",
                "wholeAddress": "480 Collins St, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493981,
            "title": "Oaks Melbourne on Market Hotel",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "625713",
            "location": {
                "address": "60 Market St, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.817936,
                "longitude": 144.9606,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "625713",
                "wholeAddress": "60 Market St, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493972,
            "title": "Oaks Melbourne on William Suites",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "4326625",
            "location": {
                "address": "350 William Street",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.811256,
                "longitude": 144.95644,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "4326625",
                "wholeAddress": "350 William Street, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493991,
            "title": "Oaks Melbourne Southbank Suites",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "10441761",
            "location": {
                "address": "57-61 City Rd",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3006",
                "latitude": -37.82196,
                "longitude": 144.96597,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "10441761",
                "wholeAddress": "57-61 City Rd, 3006 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494025,
            "title": "Platinum City Serviced Apartments",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "12947508",
            "location": {
                "address": "327 La Trobe St",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81064,
                "longitude": 144.95963,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "12947508",
                "wholeAddress": "327 La Trobe St, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494010,
            "title": "Pullman Melbourne City Centre",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "256812",
            "location": {
                "address": "265 Little Bourke Street, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81282,
                "longitude": 144.96475,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "256812",
                "wholeAddress": "265 Little Bourke Street, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494031,
            "title": "Punthill Apartment Hotels - Manhattan",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "460131",
            "location": {
                "address": "57 Flinders Lane, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.8154,
                "longitude": 144.9707,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "460131",
                "wholeAddress": "57 Flinders Lane, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494008,
            "title": "Punthill Flinders Lane Apartments",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "257029",
            "location": {
                "address": "267 Flinders Lane, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.816998,
                "longitude": 144.96545,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "257029",
                "wholeAddress": "267 Flinders Lane, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493985,
            "title": "QT Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "10712642",
            "location": {
                "address": "133 Russell St",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81334,
                "longitude": 144.96794,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "10712642",
                "wholeAddress": "133 Russell St, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493987,
            "title": "Quay West Suites Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "257049",
            "location": {
                "address": "26 Southgate Avenue, Southbank",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3006",
                "latitude": -37.820423,
                "longitude": 144.96709,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "257049",
                "wholeAddress": "26 Southgate Avenue, Southbank, 3006 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494039,
            "title": "Quest on William",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "257033",
            "location": {
                "address": "172 William St, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.814957,
                "longitude": 144.95805,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "257033",
                "wholeAddress": "172 William St, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494020,
            "title": "Quest Southbank",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "257050",
            "location": {
                "address": "14 Kavanagh St",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3006",
                "latitude": -37.822666,
                "longitude": 144.96635,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "257050",
                "wholeAddress": "14 Kavanagh St, 3006 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493966,
            "title": "Quincy Hotel Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "21510585",
            "location": {
                "address": "509 Flinders Lane",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.819443,
                "longitude": 144.95705,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "21510585",
                "wholeAddress": "509 Flinders Lane, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493983,
            "title": "Rendezvous Hotel Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "257779",
            "location": {
                "address": "328 Flinders St, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.818226,
                "longitude": 144.9635,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "257779",
                "wholeAddress": "328 Flinders St, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494046,
            "title": "Riverside Apartments Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "256832",
            "location": {
                "address": "474 Flinders St, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.819798,
                "longitude": 144.95828,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "256832",
                "wholeAddress": "474 Flinders St, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494024,
            "title": "Shadow Play Melbourne by Peppers",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "15591639",
            "location": {
                "address": "308-320 City Rd, Southbank",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3006",
                "latitude": -37.827286,
                "longitude": 144.95811,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "15591639",
                "wholeAddress": "308-320 City Rd, Southbank, 3006 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 14266332,
            "title": "Station Pier",
            "type": "OTHER",
            "askForRoomNumber": false,
            "externalId": "ChIJ58YSSLxn1moRtJkdpJw7O5A",
            "location": {
                "address": "6 Waterfront Pl",
                "city": "Port Phillip Port Melbourne",
                "countryCode": "AU",
                "postCode": "3207",
                "latitude": -37.842609599999996,
                "longitude": 144.93181579999998,
                "zoomLevel": 0,
                "origin": "GOOGLE_PLACES",
                "originId": "ChIJ58YSSLxn1moRtJkdpJw7O5A",
                "wholeAddress": "6 Waterfront Pl, 3207 Port Phillip Port Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493968,
            "title": "The Canvas Apartment Hotel",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "10388699",
            "location": {
                "address": "560 Flinders Street",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.820652,
                "longitude": 144.9558,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "10388699",
                "wholeAddress": "560 Flinders Street, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493970,
            "title": "The Great Southern Hotel Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "257350",
            "location": {
                "address": "44 Spencer St, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.819798,
                "longitude": 144.95482,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "257350",
                "wholeAddress": "44 Spencer St, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493994,
            "title": "The Howey",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "26816863",
            "location": {
                "address": "275 Little Collins Street",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.814854,
                "longitude": 144.96535,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "26816863",
                "wholeAddress": "275 Little Collins Street, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494044,
            "title": "The Langham, Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "549485",
            "location": {
                "address": "1 Southgate Avenue",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3006",
                "latitude": -37.82036,
                "longitude": 144.96571,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "549485",
                "wholeAddress": "1 Southgate Avenue, 3006 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494035,
            "title": "The Ritz-Carlton, Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "25241298",
            "location": {
                "address": "650 Lonsdale Street",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.814026,
                "longitude": 144.9531,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "25241298",
                "wholeAddress": "650 Lonsdale Street, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493980,
            "title": "The Savoy Hotel On Little Collins Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "257039",
            "location": {
                "address": "630 Little Collins Street",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.817726,
                "longitude": 144.95393,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "257039",
                "wholeAddress": "630 Little Collins Street, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494040,
            "title": "The Victoria Hotel",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "257434",
            "location": {
                "address": "215 Little Collins St, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81429,
                "longitude": 144.96713,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "257434",
                "wholeAddress": "215 Little Collins St, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493973,
            "title": "The Westin Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "257047",
            "location": {
                "address": "205 Collins Street",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.815556,
                "longitude": 144.96725,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "257047",
                "wholeAddress": "205 Collins Street, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494023,
            "title": "Travelodge Hotel Melbourne Docklands",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "1557275",
            "location": {
                "address": "66 Aurora Lane, Docklands",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3008",
                "latitude": -37.81904,
                "longitude": 144.95045,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "1557275",
                "wholeAddress": "66 Aurora Lane, Docklands, 3008 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13494027,
            "title": "Treasury On Collins Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "7085664",
            "location": {
                "address": "394 Collins St, Enter via Queen St",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.816647,
                "longitude": 144.96129,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "7085664",
                "wholeAddress": "394 Collins St, Enter via Queen St, 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493988,
            "title": "Urban Apartments Melbourne on Elizabeth",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "277683",
            "location": {
                "address": "250 Elizabeth St, ",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81247,
                "longitude": 144.96259,
                "zoomLevel": 0,
                "origin": "TRIPADVISOR_API",
                "originId": "277683",
                "wholeAddress": "250 Elizabeth St, , 3000 Melbourne"
            },
            "unLocode": [],
            "flags": []
        },
        {
            "id": 13493974,
            "title": "Vibe Hotel Melbourne",
            "type": "ACCOMMODATION",
            "askForRoomNumber": true,
            "externalId": "19260510",
            "location": {
                "address": "1 Queen St",
                "city": "Melbourne",
                "countryCode": "AU",
                "postCode": "3000",
                "latitude": -37.81879,
                "longitude": 144.96202,
                "zoomLevel": 0,
 

... [TRUNCATED — original 64637 bytes]
```

# 13. Activities updated in date range

**Method:** `GET`
**Path:** `/activity.json/list-updated`
**Summary:** IDs + lastModified timestamps for activities changed in interval.
**Path / query params:**

```json
{
    "fromDate": "2026-04-14T06:20:09.000",
    "toDate": "2026-05-14T06:20:09.000"
}
```

**Response status:** `200`

**Response body:**

```json
{
    "updatedProducts": [
        {
            "productId": 1199516,
            "updateTimestamp": "2026-04-21T20:34:13.000Z"
        },
        {
            "productId": 386262,
            "updateTimestamp": "2026-04-29T22:25:41.000Z"
        },
        {
            "productId": 120538,
            "updateTimestamp": "2026-04-30T16:40:44.000Z"
        },
        {
            "productId": 386370,
            "updateTimestamp": "2026-04-30T16:47:25.000Z"
        },
        {
            "productId": 1158410,
            "updateTimestamp": "2026-05-01T22:29:26.000Z"
        },
        {
            "productId": 1158320,
            "updateTimestamp": "2026-05-01T22:31:25.000Z"
        },
        {
            "productId": 880737,
            "updateTimestamp": "2026-05-04T18:16:22.000Z"
        },
        {
            "productId": 120540,
            "updateTimestamp": "2026-05-05T20:27:47.000Z"
        },
        {
            "productId": 386267,
            "updateTimestamp": "2026-05-05T21:15:45.000Z"
        },
        {
            "productId": 120539,
            "updateTimestamp": "2026-05-05T22:27:42.000Z"
        },
        {
            "productId": 386265,
            "updateTimestamp": "2026-05-06T18:12:41.000Z"
        },
        {
            "productId": 120534,
            "updateTimestamp": "2026-05-06T18:53:10.000Z"
        },
        {
            "productId": 386263,
            "updateTimestamp": "2026-05-06T19:04:07.000Z"
        },
        {
            "productId": 120533,
            "updateTimestamp": "2026-05-06T19:38:20.000Z"
        },
        {
            "productId": 120535,
            "updateTimestamp": "2026-05-06T20:11:17.000Z"
        },
        {
            "productId": 120536,
            "updateTimestamp": "2026-05-06T20:42:21.000Z"
        },
        {
            "productId": 120537,
            "updateTimestamp": "2026-05-07T18:07:20.000Z"
        },
        {
            "productId": 120542,
            "updateTimestamp": "2026-05-08T16:11:55.000Z"
        },
        {
            "productId": 386264,
            "updateTimestamp": "2026-05-08T16:36:06.000Z"
        },
        {
            "productId": 120541,
            "updateTimestamp": "2026-05-08T17:26:26.000Z"
        },
        {
            "productId": 386266,
            "updateTimestamp": "2026-05-08T17:55:39.000Z"
        },
        {
            "productId": 714870,
            "updateTimestamp": "2026-05-10T03:44:30.000Z"
        },
        {
            "productId": 714868,
            "updateTimestamp": "2026-05-11T01:14:10.000Z"
        },
        {
            "productId": 1082450,
            "updateTimestamp": "2026-05-11T13:15:32.000Z"
        },
        {
            "productId": 1106400,
            "updateTimestamp": "2026-05-12T09:51:16.000Z"
        },
        {
            "productId": 1082449,
            "updateTimestamp": "2026-05-12T09:53:50.000Z"
        },
        {
            "productId": 710963,
            "updateTimestamp": "2026-05-13T12:34:00.000Z"
        },
        {
            "productId": 1213293,
            "updateTimestamp": "2026-05-13T17:25:52.000Z"
        },
        {
            "productId": 952588,
            "updateTimestamp": "2026-05-14T05:29:56.000Z"
        }
    ]
}
```

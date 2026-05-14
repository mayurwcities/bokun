# 21. Accommodation search

**Method:** `POST`
**Path:** `/accommodation.json/search`
**Summary:** Paginated accommodation search.
**Path / query params:**

```json
{
    "lang": "EN",
    "currency": "USD"
}
```
**Request body:**

```json
{
    "page": 1,
    "pageSize": 5
}
```

**Response status:** `200`

**Response body:**

```json
{
    "tookInMillis": 4,
    "totalHits": 0,
    "tagFilters": [],
    "tagFacets": [],
    "termFacets": {
        "supplier": {
            "name": "supplier",
            "title": "Operator",
            "entries": [],
            "flags": [],
            "multipleSelection": false,
            "sortedEntries": []
        }
    },
    "tagFacetHierarchy": [],
    "items": []
}
```

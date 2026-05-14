# 16. Activity by slug

**Method:** `GET`
**Path:** `/activity.json/slug/{slug}`
**Summary:** Lookup activity by its human-readable slug.
**Path / query params:**

```json
{
    "slug": "great-ocean-road-12-apostles-private-luxury-tour-reverse-all-incl",
    "lang": "EN"
}
```

**Status:** ERROR

```text
Bokun GET /activity.json/slug/great-ocean-road-12-apostles-private-luxury-tour-reverse-all-incl?lang=EN -> HTTP 404 :: {"message":"Activity not found","fields":[]}
```

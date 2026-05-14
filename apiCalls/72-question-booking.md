# 72. Questions for a confirmed booking

**Method:** `GET`
**Path:** `/question.json/booking/{bookingId}`
**Summary:** Question specifications for an existing booking (vs the cart variant in #39).
**Path / query params (example):**

```json
{
    "bookingId": 123456789
}
```
**Expected response (shape):**

```json
[
    "/* BookingQuestionsDto */"
]
```

**Status:** STUB — not invoked against production.

> Not invoked — requires a real bookingId.


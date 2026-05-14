# 56. Abort a reserved booking

**Method:** `GET`
**Path:** `/booking.json/{confirmationCode}/abort-reserved`
**Summary:** Drop a reservation (slot is released).
**Path / query params (example):**

```json
{
    "confirmationCode": "WC-A1B2C3"
}
```
**Expected response (shape):**

```json
{
    "result": "aborted",
    "confirmationCode": "WC-A1B2C3"
}
```

**Status:** STUB — not invoked against production.

> Not invoked.


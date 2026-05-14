# 62. Set activity-booking customer status (ARRIVED / NO_SHOW)

**Method:** `GET`
**Path:** `/booking.json/activity-booking/{confirmationCode}/customer-status/{status}`
**Summary:** Mark a passenger as arrived or no-show. Used by operators on check-in.
**Path / query params (example):**

```json
{
    "confirmationCode": "HIG-T130778375",
    "status": "ARRIVED"
}
```
**Expected response (shape):**

```json
[
    "/* ActivityBookingDetailsDto with updated status */"
]
```

**Status:** STUB — not invoked against production.

> Not invoked.


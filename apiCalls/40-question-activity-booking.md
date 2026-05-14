# 40. Questions for one activity booking

**Method:** `GET`
**Path:** `/question.json/activity-booking/{activityBookingId}`
**Summary:** Per-product question spec. Only valid once the booking is RESERVED or CONFIRMED — server errors if booking is still in CART state.

> Live invocation while booking is in CART state returns HTTP 400 (NullPointerException server-side because the parent Booking is null). Call this endpoint only after reserve/checkout.

**Status:** STUB (not invoked — destructive endpoint; documented for reference).

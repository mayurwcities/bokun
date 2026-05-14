# 46. Activity booking by id / productConfirmationCode

**Method:** `GET`
**Path:** `/booking.json/activity-booking/{id}`
**Summary:** Look up one ActivityBookingDetailsDto by id or productConfirmationCode. Only works once the booking has moved out of CART into RESERVED/CONFIRMED.

> Live invocation while booking is in CART state returns HTTP 400. Real example confirmationCode: HIG-T130778375 from /shopping-cart.json/.../activity response (cart state).

**Status:** STUB (not invoked — destructive endpoint; documented for reference).

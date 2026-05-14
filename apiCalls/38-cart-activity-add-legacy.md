# 38. Add activity to cart (legacy /cart.json path)

**Method:** `POST`
**Path:** `/cart.json/{sessionId}/activity`
**Summary:** Legacy add-to-cart route. Prefer /shopping-cart.json/session/{sessionId}/activity which uses the modern ActivityBookingRequestDto.

> Legacy route uses a different ActivityBookingRequest schema (passengers via answers). Test invocation returned 400 because the modern payload was sent. Stick with the /shopping-cart.json variant in #32.

**Status:** STUB (not invoked — destructive endpoint; documented for reference).

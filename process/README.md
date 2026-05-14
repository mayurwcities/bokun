# Bokun tour-catalog sync — cron processes

Two PHP cron jobs that maintain a local CSV catalog of every unique Bokun tour with details and image URLs. Availability (dates/times/seats) is **not** stored here — fetch that live on the product page via `/activity.json/{id}/availabilities` or `/activity.json/{id}/upcoming-availabilities/{max}`.

| Script | Run | Purpose |
|---|---|---|
| `syncTours.php`   | **Nightly** (e.g. 03:00 local) | Rebuilds `data/tours.csv` from scratch: one row per active activity with full detail + photos. |
| `resyncTours.php` | **Every 5–15 min**             | Uses `/activity.json/list-updated` since the last watermark to refresh only the changed tours, plus reconciles against `active-ids` to drop rows for deactivated tours. |

## Layout

```
process/
├── config.php            ← hardcoded API keys + tunables
├── lib.php               ← HTTP/CSV/state/log helpers
├── syncTours.php         ← full catalog sync (nightly)
├── resyncTours.php       ← incremental refresh (frequent)
├── rewindWatermark.php   ← test helper (rewinds last_resync by N days)
├── README.md
├── data/
│   ├── tours.csv         ← output, atomically replaced
│   ├── last_sync.json    ← state (watermark, counts)
│   └── .lockfile         ← runtime lock (flock-based)
└── logs/
    └── YYYY-MM-DD.log    ← per-day log file, ISO timestamps
```

## CSV columns

One row per unique activity. Column groups:

### Identity
| Column | Source |
|---|---|
| `activity_id`        | `ActivityDto.id` — primary key |
| `external_id`        | `ActivityDto.externalId` — supplier's own code (often blank) |
| `slug`               | URL-safe slug for SEO links |
| `title`              | Display title |
| `excerpt`            | Short non-HTML summary (≤255 chars) |
| `description_html`   | Long-form description, **may contain HTML** |

### Classification
| Column | Notes |
|---|---|
| `product_category`   | `ACTIVITIES`, `ACCOMMODATION`, … |
| `activity_type`      | `DAY_TOUR_OR_ACTIVITY`, `MULTI_DAY`, etc. |
| `booking_type`       | `DATE` / `DATE_AND_TIME` / `PASS` |
| `meeting_type`       | `MEET_ON_LOCATION` / `MEET_ON_LOCATION_OR_PICK_UP` / etc. |
| `private_activity`   | `0` / `1` |
| `duration_text`      | "3 hours", "12 hours", etc. |
| `duration_minutes`   | int (when available) |
| `languages_csv`      | comma-separated language tags e.g. `EN_GB,de,es_419` |
| `base_language`      | primary language of the content |

### Vendor / supplier
| Column |
|---|
| `supplier_id`, `supplier_title`, `supplier_currency`, `supplier_country`, `timezone` |

### Cover image (split out for easy use)
| Column |
|---|
| `key_photo_id`, `key_photo_url` (original S3 URL), `key_photo_alt`, `key_photo_width`, `key_photo_height` |
| `key_photo_thumb_url`   — Bokun CDN `?w=80&h=80&mode=crop` |
| `key_photo_preview_url` — Bokun CDN `?w=300&h=300` |
| `key_photo_large_url`   — Bokun CDN `?w=660&h=660` |

### Gallery
| Column |
|---|
| `photo_count` |
| `photo_urls_csv` — pipe-separated `originalUrl`s, key photo first |
| `photos_json` — JSON array; each photo has `id`, `originalUrl`, `alternateText`, `width`, `height`, and `derived: { thumbnail, preview, large }` |
| `videos_json` — JSON array `[{title,url,provider}]` |

### Booking ergonomics
| Column |
|---|
| `pricing_categories_json` — `[ { id, title, fullTitle, ticketCategory (ADULT/CHILD/…), minAge, maxAge } ]` |
| `rates_json` — `[ { id, title, description, pricedPerPerson, minPerBooking, maxPerBooking, pricingCategoryIds, pickupSelectionType, pickupPricingType } ]` |
| `cancellation_policy_title`, `cancellation_policy_json` |
| `pickup_available` / `dropoff_available` |

### Location
| Column |
|---|
| `start_points_json`, `end_points_json` — `[{title,address,lat,lng}]` |
| `location_address`, `location_lat`, `location_lng` — top-level pin (falls back to first start point) |

### Marketing
| Column |
|---|
| `categories_csv`, `keywords_csv`, `flags_csv` |
| `review_rating`, `review_count`, `published` |

### Timestamps
| Column |
|---|
| `creation_date`, `last_modified`, `last_published` — strings as Bokun returns them |
| `fetched_at` — ISO-8601 UTC of when this row was last written |

## State file (`data/last_sync.json`)

```json
{
  "last_full_sync": "2026-05-14T03:00:21Z",
  "last_full_sync_rows": 42,
  "last_full_sync_activities": 51,
  "last_full_sync_skipped": [],
  "last_resync": "2026-05-14T03:20:12Z",
  "last_resync_modified_count": 3,
  "last_resync_refreshed": 3,
  "last_resync_deactivated": [],
  "last_resync_skipped": []
}
```

`last_resync` is the watermark for the next `resyncTours.php` run. A full sync resets it to "now" so the same window isn't re-processed.

## Locking

Both scripts acquire an exclusive `flock()` on `data/.lockfile`. Second invocation exits `2` (no-op, no log spam). Stale locks older than `lock_max_age` (default 2 h) are auto-removed.

## Configuration knobs (`config.php`)

| Key | Default | Controls |
|---|---|---|
| `access_key`, `secret_key`, `host` | (hardcoded) | Credentials + production / sandbox host |
| `lang` / `currency` | `EN` / `USD` | Locale for the response (drives `title`, `description`, money) |
| `request_delay_us` | `150000` | Sleep between requests (≈ 6 rps; stays under 400 rpm) |
| `max_retries` / `retry_backoff_base` | `4` / `2` | Retries on 429/5xx, doubling each attempt |
| `log_level` | `info` | `debug` \| `info` \| `warn` \| `error` |
| `lock_max_age` | `7200` (2 h) | Stale-lock cleanup threshold |

## Install crons

```cron
# Bokun tour catalog sync

# Nightly full rebuild at 03:00 server time
0 3 * * * cd /Users/wcities/ReactStudy/bokunApis && /usr/local/bin/php process/syncTours.php >> process/logs/cron.out 2>&1

# Incremental refresh every 10 minutes
*/10 * * * * cd /Users/wcities/ReactStudy/bokunApis && /usr/local/bin/php process/resyncTours.php >> process/logs/cron.out 2>&1
```

## First-run order

```bash
# 1) Build the initial catalog
php process/syncTours.php

# 2) From now on, incrementals keep it fresh
php process/resyncTours.php
```

`resyncTours.php` exits `3` if no full sync has run yet.

## Exit codes

| Exit | Meaning |
|---|---|
| 0 | Success |
| 1 | Fatal error (logged) |
| 2 | Another sync is already running (lock held) |
| 3 | (resync only) — no prior full sync; run `syncTours.php` first |

## Common ops

```bash
# Watch a sync in progress
tail -f process/logs/$(date -u +%F).log

# Inspect the current watermark + counts
cat process/data/last_sync.json

# How many tours do we have?
tail -n +2 process/data/tours.csv | wc -l

# Find a tour by id (column 1)
awk -F, '$1 == "1082449"' process/data/tours.csv

# Force a full rebuild now
rm -f process/data/.lockfile && php process/syncTours.php
```

## Operational notes

- **No availability in this CSV.** Dates / times / seat counts are intentionally not cached here — they change every time a booking is made. Fetch them live: `GET /activity.json/{id}/upcoming-availabilities/{max}` for product pages, `GET /activity.json/{id}/availabilities?start=…&end=…` for calendar views.
- **Deactivated tours.** `resyncTours.php` cross-references `active-ids` and drops rows for tours that are no longer sellable. `last_resync_deactivated` lists removed ids.
- **Photo URLs.** `key_photo_url` and entries in `photo_urls_csv` are S3 originals (`bokun.s3.amazonaws.com`). The derived URLs (`*_thumb_url`, `*_preview_url`, `*_large_url`, and `photos_json[*].derived`) hit Bokun's image CDN (`imgcdn.bokun.tools`) and can be hot-linked directly from your frontend.
- **Rate limit.** ~51 activities × 1 detail call each ≈ 51 requests per full sync; far under the 400 rpm cap.
- **Security.** `config.php` contains live secrets. Keep `process/` outside the web docroot or block `*.php` HTTP access. `chmod 600 config.php` is a sensible baseline.
- **Log rotation.** Add `find process/logs -name '*.log' -mtime +30 -delete` to a weekly cron.

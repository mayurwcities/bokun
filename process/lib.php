<?php
/**
 * Shared helpers for the Bokun availability sync cron scripts (PHP 7.3+).
 *
 *  - bokun_request()       — HMAC-signed cURL with retries
 *  - state_load() / save() — JSON state (last_sync ts, etc.)
 *  - csv_open() / write()  — streaming CSV writer (append/replace modes)
 *  - csv_read_all()        — load existing CSV into memory keyed by activity_id
 *  - logmsg()              — leveled logger to per-day file
 *  - lock_acquire() / release()
 */

declare(strict_types=1);

// -----------------------------------------------------------------------------
// HTTP + signing
// -----------------------------------------------------------------------------

function bokun_sign(string $date, string $accessKey, string $secretKey, string $method, string $path): string
{
    $s = $date . $accessKey . strtoupper($method) . $path;
    return base64_encode(hash_hmac('sha1', $s, $secretKey, true));
}

function bokun_date_utc(): string
{
    return gmdate('Y-m-d H:i:s');
}

/**
 * Signed cURL with retry on 429 / 5xx.
 * Returns ['status'=>int,'body'=>mixed (json-decoded if json content-type)].
 * Throws RuntimeException on non-retryable failure.
 */
function bokun_request(array $cfg, string $method, string $path, $body = null): array
{
    $maxRetries  = (int) $cfg['max_retries'];
    $backoffBase = (int) $cfg['retry_backoff_base'];

    for ($attempt = 0; $attempt <= $maxRetries; $attempt++) {
        $date = bokun_date_utc();
        $sig  = bokun_sign($date, $cfg['access_key'], $cfg['secret_key'], $method, $path);

        $headers = [
            'X-Bokun-Date: ' . $date,
            'X-Bokun-AccessKey: ' . $cfg['access_key'],
            'X-Bokun-Signature: ' . $sig,
            'Accept: application/json',
        ];

        $payload = null;
        if ($body !== null) {
            $payload = is_string($body) ? $body : json_encode($body, JSON_UNESCAPED_SLASHES);
            $headers[] = 'Content-Type: application/json;charset=UTF-8';
            $headers[] = 'Content-Length: ' . strlen($payload);
        }

        $ch = curl_init('https://' . $cfg['host'] . $path);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => strtoupper($method),
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_HEADER         => true,
            CURLOPT_TIMEOUT        => 60,
        ]);
        if ($payload !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        }

        $raw = curl_exec($ch);
        if ($raw === false) {
            $err = curl_error($ch);
            curl_close($ch);
            if ($attempt < $maxRetries) {
                sleep($backoffBase << $attempt);
                continue;
            }
            throw new RuntimeException("cURL error after $attempt retries: $err");
        }

        $status     = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $hdrSize    = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $rawHeaders = substr($raw, 0, $hdrSize);
        $rawBody    = substr($raw, $hdrSize);
        curl_close($ch);

        // Parse headers for content-type + retry-after
        $hdrs = [];
        foreach (preg_split("/\r\n|\n|\r/", $rawHeaders) as $line) {
            if (strpos($line, ':') === false) continue;
            list($k, $v) = explode(':', $line, 2);
            $hdrs[strtolower(trim($k))] = trim($v);
        }
        $isJson = isset($hdrs['content-type']) && stripos($hdrs['content-type'], 'json') !== false;
        $decoded = ($isJson && $rawBody !== '') ? json_decode($rawBody, true) : $rawBody;

        if ($status >= 200 && $status < 300) {
            return ['status' => $status, 'body' => $decoded, 'headers' => $hdrs];
        }

        // 429 — honor Retry-After. 5xx — exponential backoff.
        if (($status === 429 || ($status >= 500 && $status < 600)) && $attempt < $maxRetries) {
            $wait = $backoffBase << $attempt;
            if ($status === 429 && isset($hdrs['retry-after'])) {
                $wait = max($wait, (int) $hdrs['retry-after']);
            }
            sleep($wait);
            continue;
        }

        $msg = "$method $path -> $status :: " . (is_string($decoded) ? substr($decoded, 0, 500) : json_encode($decoded));
        throw new RuntimeException($msg);
    }
    throw new RuntimeException("Unreachable");
}

// -----------------------------------------------------------------------------
// State (last_sync, etc.)
// -----------------------------------------------------------------------------

function state_load(string $path): array
{
    if (!is_file($path)) {
        return ['last_full_sync' => null, 'last_resync' => null, 'rows_written' => 0];
    }
    $j = json_decode((string) file_get_contents($path), true);
    return is_array($j) ? $j : ['last_full_sync' => null, 'last_resync' => null, 'rows_written' => 0];
}

function state_save(string $path, array $state): void
{
    $tmp = $path . '.tmp';
    file_put_contents($tmp, json_encode($state, JSON_PRETTY_PRINT));
    rename($tmp, $path);
}

// -----------------------------------------------------------------------------
// CSV
// -----------------------------------------------------------------------------

const CSV_COLUMNS = [
    // Identity
    'activity_id',
    'external_id',
    'slug',
    'title',
    'excerpt',
    'description_html',
    // Classification
    'product_category',
    'activity_type',
    'booking_type',
    'meeting_type',
    'private_activity',
    'duration_text',
    'duration_minutes',
    'languages_csv',
    'base_language',
    // Vendor / supplier
    'supplier_id',
    'supplier_title',
    'supplier_currency',
    'supplier_country',
    'timezone',
    // Cover image (split out for easy reading)
    'key_photo_id',
    'key_photo_url',
    'key_photo_alt',
    'key_photo_width',
    'key_photo_height',
    'key_photo_thumb_url',
    'key_photo_preview_url',
    'key_photo_large_url',
    // Gallery
    'photo_count',
    'photo_urls_csv',
    'photos_json',
    'videos_json',
    // Booking ergonomics
    'pricing_categories_json',
    'rates_json',
    'cancellation_policy_title',
    'cancellation_policy_json',
    'pickup_available',
    'dropoff_available',
    // Location
    'start_points_json',
    'end_points_json',
    'location_address',
    'location_lat',
    'location_lng',
    // Marketing
    'categories_csv',
    'keywords_csv',
    'flags_csv',
    'review_rating',
    'review_count',
    'published',
    // Timestamps
    'creation_date',
    'last_modified',
    'last_published',
    'fetched_at',
];

function csv_open(string $path, string $mode = 'w')
{
    $fh = fopen($path, $mode);
    if (!$fh) {
        throw new RuntimeException("Cannot open $path for $mode");
    }
    if ($mode === 'w') {
        fputcsv($fh, CSV_COLUMNS, ',', '"', '\\');
    }
    return $fh;
}

function csv_write_row($fh, array $row): void
{
    $line = [];
    foreach (CSV_COLUMNS as $col) {
        $v = $row[$col] ?? '';
        if (is_array($v)) { $v = json_encode($v, JSON_UNESCAPED_SLASHES); }
        elseif (is_bool($v)) { $v = $v ? '1' : '0'; }
        $line[] = $v;
    }
    fputcsv($fh, $line, ',', '"', '\\');
}

/** Load entire CSV into rows keyed by activity_id. */
function csv_read_all(string $path): array
{
    if (!is_file($path)) return [];
    $fh = fopen($path, 'r');
    $header = fgetcsv($fh, 0, ',', '"', '\\');
    if (!$header) { fclose($fh); return []; }
    $idx = array_flip($header);
    $byActivity = [];
    while (($row = fgetcsv($fh, 0, ',', '"', '\\')) !== false) {
        $aid = $row[$idx['activity_id']] ?? '';
        if ($aid === '') continue;
        $assoc = [];
        foreach ($header as $i => $col) {
            $assoc[$col] = $row[$i] ?? '';
        }
        $byActivity[$aid] = $assoc;
    }
    fclose($fh);
    return $byActivity;
}

/** Rewrite the CSV from an activity_id => row map. */
function csv_rewrite(string $path, array $byActivity): int
{
    $tmp = $path . '.tmp';
    $fh = csv_open($tmp, 'w');
    $count = 0;
    foreach ($byActivity as $row) {
        csv_write_row($fh, $row);
        $count++;
    }
    fclose($fh);
    rename($tmp, $path);
    return $count;
}

/** Look up a derived photo URL by name (thumbnail / preview / large). */
function _derived_photo(array $photo, string $name): string
{
    foreach ($photo['derived'] ?? [] as $d) {
        if (($d['name'] ?? '') === $name) {
            return (string) ($d['url'] ?? '');
        }
    }
    return '';
}

/** Build a compact JSON representation of one photo including its derived sizes. */
function _photo_summary(array $photo): array
{
    $derived = [];
    foreach ($photo['derived'] ?? [] as $d) {
        if (!empty($d['name'])) {
            $derived[$d['name']] = $d['url'] ?? '';
        }
    }
    return [
        'id'            => $photo['id'] ?? null,
        'originalUrl'   => $photo['originalUrl'] ?? '',
        'alternateText' => $photo['alternateText'] ?? '',
        'width'         => $photo['width'] ?? '',
        'height'        => $photo['height'] ?? '',
        'derived'       => $derived,
    ];
}

/**
 * Flatten one ActivityDto (the response of GET /activity.json/{id}) into the
 * tour-catalog CSV row.
 */
function flatten_activity(array $a, string $fetchedAt): array
{
    $key = $a['keyPhoto'] ?? [];

    // Gallery photos (skip key photo to avoid duplication in the gallery list).
    $photos       = [];
    $photoUrls    = [];
    $keyPhotoId   = $key['id'] ?? null;
    foreach ($a['photos'] ?? [] as $p) {
        if (!is_array($p)) continue;
        if ($keyPhotoId !== null && ($p['id'] ?? null) === $keyPhotoId) {
            // Already represented as key photo. Skip duplicate.
            continue;
        }
        $photos[]    = _photo_summary($p);
        $photoUrls[] = $p['originalUrl'] ?? '';
    }
    // Always include the key photo first when we have one.
    if (!empty($key)) {
        array_unshift($photoUrls, $key['originalUrl'] ?? '');
        array_unshift($photos,    _photo_summary($key));
    }
    $photoUrls = array_values(array_filter($photoUrls, function ($u) { return $u !== ''; }));

    // Videos.
    $videos = [];
    foreach ($a['videos'] ?? [] as $v) {
        $videos[] = [
            'title'    => $v['title']    ?? '',
            'url'      => $v['url']      ?? '',
            'provider' => $v['provider'] ?? '',
        ];
    }

    // Pricing categories — keep only what's useful for UI ticket-picker.
    $pricingCategories = [];
    foreach ($a['pricingCategories'] ?? [] as $pc) {
        $pricingCategories[] = [
            'id'             => $pc['id'] ?? null,
            'title'          => $pc['title'] ?? '',
            'fullTitle'      => $pc['fullTitle'] ?? '',
            'ticketCategory' => $pc['ticketCategory'] ?? '',
            'minAge'         => $pc['minAge'] ?? null,
            'maxAge'         => $pc['maxAge'] ?? null,
            'occupancyCount' => $pc['occupancyCount'] ?? null,
        ];
    }

    // Rates — keep id+title+pricedPerPerson + pricingCategoryIds for UI logic.
    $rates = [];
    foreach ($a['rates'] ?? [] as $r) {
        $rates[] = [
            'id'                  => $r['id'] ?? null,
            'title'               => $r['title'] ?? '',
            'description'         => $r['description'] ?? '',
            'pricedPerPerson'     => !empty($r['pricedPerPerson']),
            'minPerBooking'       => $r['minPerBooking'] ?? null,
            'maxPerBooking'       => $r['maxPerBooking'] ?? null,
            'pricingCategoryIds'  => $r['pricingCategoryIds'] ?? [],
            'allPricingCategories'=> !empty($r['allPricingCategories']),
            'pickupSelectionType' => $r['pickupSelectionType'] ?? null,
            'pickupPricingType'   => $r['pickupPricingType'] ?? null,
        ];
    }

    // Categories list (just title strings).
    $categoryNames = [];
    foreach ($a['categories'] ?? [] as $c) {
        if (!empty($c['title'])) { $categoryNames[] = $c['title']; }
    }

    // Build a human-readable single-line address from Bokun's structured address object.
    $formatAddress = function ($addr) {
        if (is_string($addr)) return $addr;
        if (!is_array($addr)) return '';
        $parts = [];
        foreach (['addressLine1', 'addressLine2', 'city', 'state', 'postalCode', 'countryCode'] as $k) {
            if (!empty($addr[$k]) && is_scalar($addr[$k])) { $parts[] = (string) $addr[$k]; }
        }
        return implode(', ', array_unique($parts));
    };

    // Start / end points: keep title + location only.
    $simplifyPoint = function ($p) use ($formatAddress) {
        if (!is_array($p)) return null;
        $addr = $p['address'] ?? ($p['location']['address'] ?? '');
        return [
            'title'   => $p['title'] ?? '',
            'address' => $formatAddress($addr),
            'lat'     => $p['location']['geoPoint']['latitude']
                         ?? ($p['address']['latitude'] ?? null),
            'lng'     => $p['location']['geoPoint']['longitude']
                         ?? ($p['address']['longitude'] ?? null),
        ];
    };
    $startPoints = array_values(array_filter(array_map($simplifyPoint, $a['startPoints'] ?? [])));
    $endPoints   = array_values(array_filter(array_map($simplifyPoint, $a['endPoints']   ?? [])));

    // Top-level location (often present on map-anchored activities).
    $loc = $a['location'] ?? [];
    $locAddress = $formatAddress($loc['address'] ?? '');
    $locLat     = $loc['geoPoint']['latitude']  ?? '';
    $locLng     = $loc['geoPoint']['longitude'] ?? '';
    if ($locAddress === '' && !empty($startPoints)) {
        $locAddress = (string) ($startPoints[0]['address'] ?? '');
        $locLat     = $startPoints[0]['lat'] ?? '';
        $locLng     = $startPoints[0]['lng'] ?? '';
    }

    // Cancellation policy — title + raw payload.
    $cancel = $a['cancellationPolicy'] ?? [];

    return [
        'activity_id'            => (string) ($a['id'] ?? ''),
        'external_id'            => (string) ($a['externalId'] ?? ''),
        'slug'                   => (string) ($a['slug'] ?? ''),
        'title'                  => (string) ($a['title'] ?? ''),
        'excerpt'                => (string) ($a['excerpt'] ?? ''),
        'description_html'       => (string) ($a['description'] ?? ''),

        'product_category'       => (string) ($a['productCategory'] ?? ''),
        'activity_type'          => (string) ($a['activityType'] ?? ''),
        'booking_type'           => (string) ($a['bookingType'] ?? ''),
        'meeting_type'           => (string) ($a['meetingType'] ?? ''),
        'private_activity'       => !empty($a['privateActivity']) ? '1' : '0',
        'duration_text'          => (string) ($a['durationText'] ?? ''),
        'duration_minutes'       => isset($a['durationInMinutes']) ? (string) (int) $a['durationInMinutes'] : '',
        'languages_csv'          => implode(',', $a['languages'] ?? []),
        'base_language'          => (string) ($a['baseLanguage'] ?? ''),

        'supplier_id'            => (string) ($a['vendor']['id'] ?? ''),
        'supplier_title'         => (string) ($a['vendor']['title'] ?? ''),
        'supplier_currency'      => (string) ($a['vendor']['currencyCode'] ?? ''),
        'supplier_country'       => (string) ($a['vendor']['countryCode'] ?? ''),
        'timezone'               => (string) ($a['timeZone'] ?? ''),

        'key_photo_id'           => (string) ($key['id'] ?? ''),
        'key_photo_url'          => (string) ($key['originalUrl'] ?? ''),
        'key_photo_alt'          => (string) ($key['alternateText'] ?? ''),
        'key_photo_width'        => (string) ($key['width'] ?? ''),
        'key_photo_height'       => (string) ($key['height'] ?? ''),
        'key_photo_thumb_url'    => _derived_photo($key, 'thumbnail'),
        'key_photo_preview_url'  => _derived_photo($key, 'preview'),
        'key_photo_large_url'    => _derived_photo($key, 'large'),

        'photo_count'            => (string) count($photoUrls),
        'photo_urls_csv'         => implode(' | ', $photoUrls),
        'photos_json'            => $photos,
        'videos_json'            => $videos,

        'pricing_categories_json'  => $pricingCategories,
        'rates_json'               => $rates,
        'cancellation_policy_title'=> (string) ($cancel['title'] ?? ''),
        'cancellation_policy_json' => $cancel,
        'pickup_available'         => !empty($a['pickupService']) ? '1' : '0',
        'dropoff_available'        => !empty($a['dropoffService']) ? '1' : '0',

        'start_points_json'      => $startPoints,
        'end_points_json'        => $endPoints,
        'location_address'       => (string) $locAddress,
        'location_lat'           => $locLat === '' ? '' : (string) $locLat,
        'location_lng'           => $locLng === '' ? '' : (string) $locLng,

        'categories_csv'         => implode(', ', $categoryNames),
        'keywords_csv'           => implode(', ', $a['keywords'] ?? []),
        'flags_csv'              => implode(', ', $a['flags'] ?? []),
        'review_rating'          => isset($a['reviewRating']) ? (string) $a['reviewRating'] : '',
        'review_count'           => isset($a['reviewCount'])  ? (string) $a['reviewCount']  : '',
        'published'              => !empty($a['published']) ? '1' : '0',

        'creation_date'          => (string) ($a['creationDate'] ?? ''),
        'last_modified'          => (string) ($a['lastModified'] ?? ''),
        'last_published'         => (string) ($a['lastPublished'] ?? ''),
        'fetched_at'             => $fetchedAt,
    ];
}

// -----------------------------------------------------------------------------
// Logging + lock
// -----------------------------------------------------------------------------

function logmsg(array $cfg, string $level, string $msg): void
{
    $levels = ['debug' => 10, 'info' => 20, 'warn' => 30, 'error' => 40];
    if ($levels[$level] < ($levels[$cfg['log_level']] ?? 20)) return;
    @mkdir($cfg['log_dir'], 0775, true);
    $line = sprintf("[%s] [%s] [%s] %s\n", gmdate('Y-m-d\TH:i:s\Z'), getmypid(), strtoupper($level), $msg);
    file_put_contents($cfg['log_dir'] . '/' . gmdate('Y-m-d') . '.log', $line, FILE_APPEND | LOCK_EX);
    if (PHP_SAPI === 'cli') { fwrite(STDERR, $line); }
}

/** Returns a file handle that holds an exclusive lock. Returns null if blocked. */
function lock_acquire(array $cfg)
{
    @mkdir(dirname($cfg['lock_path']), 0775, true);
    if (file_exists($cfg['lock_path']) && (time() - filemtime($cfg['lock_path'])) > $cfg['lock_max_age']) {
        @unlink($cfg['lock_path']);
        logmsg($cfg, 'warn', 'stale lockfile removed (older than lock_max_age)');
    }
    $fh = fopen($cfg['lock_path'], 'c');
    if (!$fh) return null;
    if (!flock($fh, LOCK_EX | LOCK_NB)) {
        fclose($fh);
        return null;
    }
    ftruncate($fh, 0);
    fwrite($fh, json_encode(['pid' => getmypid(), 'started_at' => gmdate('c')]));
    fflush($fh);
    return $fh;
}

function lock_release($fh): void
{
    if ($fh) {
        flock($fh, LOCK_UN);
        fclose($fh);
    }
}

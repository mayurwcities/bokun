<?php
/**
 * Bokun REST v1 API client (PHP 7.3 compatible).
 *
 * Auth: HMAC-SHA1 of (date + accessKey + METHOD + path), base64 encoded,
 *       sent in X-Bokun-Signature alongside X-Bokun-Date and X-Bokun-AccessKey.
 *
 * Usage:
 *   $bokun = new BokunClient('ACCESS_KEY', 'SECRET_KEY');           // production
 *   $bokun = new BokunClient('AK', 'SK', 'api.bokuntest.com');      // sandbox
 *   $res   = $bokun->get('/activity.json/active-ids');
 *   $hits  = $bokun->post('/activity.json/search?lang=EN&currency=USD', ['page'=>1,'pageSize'=>10]);
 */

declare(strict_types=1);

class BokunClient
{
    const HOST_PROD    = 'api.bokun.io';
    const HOST_SANDBOX = 'api.bokuntest.com';

    /** @var string */ private $accessKey;
    /** @var string */ private $secretKey;
    /** @var string */ private $host;
    /** @var int */    private $timeout;

    public function __construct(string $accessKey, string $secretKey, string $host = self::HOST_PROD, int $timeout = 30)
    {
        if ($accessKey === '' || $secretKey === '') {
            throw new InvalidArgumentException('accessKey and secretKey are required');
        }
        $this->accessKey = $accessKey;
        $this->secretKey = $secretKey;
        $this->host      = $host;
        $this->timeout   = $timeout;
    }

    /** UTC formatted date "yyyy-MM-dd HH:mm:ss" — required by Bokun. */
    public static function bokunDate(): string
    {
        return gmdate('Y-m-d H:i:s');
    }

    /** Build the X-Bokun-Signature header value. */
    public function sign(string $date, string $method, string $path): string
    {
        $stringToSign = $date . $this->accessKey . strtoupper($method) . $path;
        return base64_encode(hash_hmac('sha1', $stringToSign, $this->secretKey, true));
    }

    /**
     * Low-level request. $path must include the query string (e.g. "/activity.json/search?lang=EN").
     * $body is JSON-encoded for POST/PUT. Returns ['status'=>int, 'headers'=>array, 'body'=>mixed].
     */
    public function request(string $method, string $path, $body = null): array
    {
        $method = strtoupper($method);
        $date   = self::bokunDate();
        $sig    = $this->sign($date, $method, $path);

        $headers = [
            'X-Bokun-Date: ' . $date,
            'X-Bokun-AccessKey: ' . $this->accessKey,
            'X-Bokun-Signature: ' . $sig,
            'Accept: application/json',
        ];

        $payload = null;
        if ($body !== null) {
            $payload = is_string($body) ? $body : json_encode($body, JSON_UNESCAPED_SLASHES);
            $headers[] = 'Content-Type: application/json;charset=UTF-8';
            $headers[] = 'Content-Length: ' . strlen($payload);
        }

        $url = 'https://' . $this->host . $path;
        $ch  = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_HEADER         => true,
            CURLOPT_TIMEOUT        => $this->timeout,
            CURLOPT_FOLLOWLOCATION => false,
        ]);
        if ($payload !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        }

        $raw = curl_exec($ch);
        if ($raw === false) {
            $err = curl_error($ch);
            curl_close($ch);
            throw new RuntimeException("Bokun cURL error: $err");
        }

        $status     = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $headerSize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $rawHeaders = substr($raw, 0, $headerSize);
        $rawBody    = substr($raw, $headerSize);
        curl_close($ch);

        $parsedHeaders = $this->parseHeaders($rawHeaders);
        $isJson = isset($parsedHeaders['content-type']) && stripos($parsedHeaders['content-type'], 'json') !== false;
        $bodyDecoded = ($isJson && $rawBody !== '') ? json_decode($rawBody, true) : $rawBody;

        if ($status < 200 || $status >= 300) {
            $msg = "Bokun $method $path -> HTTP $status";
            $err = new RuntimeException($msg . ' :: ' . (is_string($bodyDecoded) ? substr($bodyDecoded, 0, 500) : json_encode($bodyDecoded)));
            throw $err;
        }

        return ['status' => $status, 'headers' => $parsedHeaders, 'body' => $bodyDecoded];
    }

    public function get(string $path): array
    {
        return $this->request('GET', $path);
    }

    public function post(string $path, $body): array
    {
        return $this->request('POST', $path, $body);
    }

    // ---------------------------------------------------------------------
    // Convenience wrappers around the most-used endpoints.
    // ---------------------------------------------------------------------

    public function activeActivityIds(): array
    {
        return $this->get('/activity.json/active-ids');
    }

    /** $query is an ActivityQuery (see ActivityQuery schema). */
    public function activitySearch(array $query, array $params = ['lang' => 'EN', 'currency' => 'USD']): array
    {
        return $this->post('/activity.json/search' . self::qs($params), $query);
    }

    public function getActivity(int $id, array $params = ['lang' => 'EN', 'currency' => 'USD']): array
    {
        return $this->get('/activity.json/' . $id . self::qs($params));
    }

    public function getActivityBySlug(string $slug, array $params = ['lang' => 'EN']): array
    {
        return $this->get('/activity.json/slug/' . rawurlencode($slug) . self::qs($params));
    }

    public function listActivitiesByIds(array $ids, array $params = ['lang' => 'EN', 'currency' => 'USD']): array
    {
        return $this->get('/activity.json/list-by-id' . self::qs(array_merge($params, ['ids' => implode(',', $ids)])));
    }

    public function activityAvailabilities(int $id, string $start, string $end, array $params = ['lang' => 'EN', 'currency' => 'USD']): array
    {
        return $this->get('/activity.json/' . $id . '/availabilities'
            . self::qs(array_merge($params, ['start' => $start, 'end' => $end])));
    }

    public function upcomingAvailabilities(int $id, int $max = 10, array $params = ['lang' => 'EN', 'currency' => 'USD']): array
    {
        return $this->get('/activity.json/' . $id . '/upcoming-availabilities/' . $max . self::qs($params));
    }

    public function priceList(int $id, array $params = ['currency' => 'USD']): array
    {
        return $this->get('/activity.json/' . $id . '/price-list' . self::qs($params));
    }

    public function pickupPlaces(int $id, array $params = ['lang' => 'EN', 'currency' => 'USD']): array
    {
        return $this->get('/activity.json/' . $id . '/pickup-places' . self::qs($params));
    }

    // ----- Cart -----

    public function getCart(string $sessionId, array $params = ['lang' => 'EN', 'currency' => 'USD']): array
    {
        return $this->get('/shopping-cart.json/session/' . rawurlencode($sessionId) . self::qs($params));
    }

    public function addActivityToCart(string $sessionId, array $bookingRequest, array $params = ['lang' => 'EN', 'currency' => 'USD']): array
    {
        return $this->post('/shopping-cart.json/session/' . rawurlencode($sessionId) . '/activity' . self::qs($params), $bookingRequest);
    }

    public function removeActivityFromCart(string $sessionId, int $activityBookingId, array $params = ['lang' => 'EN', 'currency' => 'USD']): array
    {
        return $this->get('/shopping-cart.json/session/' . rawurlencode($sessionId) . '/remove-activity/' . $activityBookingId . self::qs($params));
    }

    // ----- Checkout -----

    public function checkoutOptions(string $sessionId): array
    {
        return $this->get('/checkout.json/options/shopping-cart/' . rawurlencode($sessionId));
    }

    public function submitCheckout(array $checkoutRequest, array $params = ['lang' => 'EN']): array
    {
        return $this->post('/checkout.json/submit' . self::qs($params), $checkoutRequest);
    }

    public function confirmReservedCheckout(string $confirmationCode, array $bookingConfirmation): array
    {
        return $this->post('/checkout.json/confirm-reserved/' . rawurlencode($confirmationCode), $bookingConfirmation);
    }

    // ----- Direct booking (bypasses cart) -----

    public function reserveAndConfirmActivity(array $singleActivityBookingRequest): array
    {
        return $this->post('/booking.json/activity-booking/reserve-and-confirm', $singleActivityBookingRequest);
    }

    // ----- Booking lookup / lifecycle -----

    public function getBooking(string $confirmationCode): array
    {
        return $this->get('/booking.json/booking/' . rawurlencode($confirmationCode));
    }

    public function getActivityBooking(string $idOrCode): array
    {
        return $this->get('/booking.json/activity-booking/' . rawurlencode($idOrCode));
    }

    public function cancelBooking(string $confirmationCode): array
    {
        return $this->get('/booking.json/cancel-booking/' . rawurlencode($confirmationCode));
    }

    public function cancelProductBooking(string $productConfirmationCode): array
    {
        return $this->get('/booking.json/cancel-product-booking/' . rawurlencode($productConfirmationCode));
    }

    public function getTicket(string $productConfirmationCode): array
    {
        return $this->get('/booking.json/activity-booking/' . rawurlencode($productConfirmationCode) . '/ticket');
    }

    // ---------------------------------------------------------------------

    /** Build a query string from an associative array. Returns "" if empty. */
    public static function qs(array $params): string
    {
        $params = array_filter($params, function ($v) { return $v !== null && $v !== ''; });
        if (empty($params)) {
            return '';
        }
        return '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
    }

    private function parseHeaders(string $raw): array
    {
        $out = [];
        foreach (preg_split("/\r\n|\n|\r/", $raw) as $line) {
            if (strpos($line, ':') === false) {
                continue;
            }
            list($k, $v) = explode(':', $line, 2);
            $out[strtolower(trim($k))] = trim($v);
        }
        return $out;
    }
}

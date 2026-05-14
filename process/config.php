<?php
/**
 * Hardcoded configuration for the Bokun availability sync cron jobs.
 *
 * SECURITY: keep this file OUTSIDE the web docroot. It contains live API
 * credentials. If you must keep it under the project root, add an .htaccess
 * (Apache) or nginx `location` deny rule to block HTTP access to *.php in
 * this directory.
 */

return [
    // ----- Credentials -----
    'access_key' => '416c65d91dcc4bfe8e401cfbe400533a',
    'secret_key' => 'f325a1cbb1a947df931ce4a2e4305394',
    'host'       => 'api.bokun.io',         // or 'api.bokuntest.com' for sandbox

    // ----- Output -----
    'csv_path'        => __DIR__ . '/data/tours.csv',
    'state_path'      => __DIR__ . '/data/last_sync.json',
    'lock_path'       => __DIR__ . '/data/.lockfile',
    'log_dir'         => __DIR__ . '/logs',

    // ----- Tunables -----
    'lang'                => 'EN',
    'currency'            => 'USD',
    // Sleep between requests, in microseconds — keeps us comfortably under 400 rpm.
    'request_delay_us'    => 150000,         // 150ms ≈ 6 req/s ≈ 360 rpm
    // Retries on 5xx / 429.
    'max_retries'         => 4,
    'retry_backoff_base'  => 2,              // seconds; doubles each retry
    // Log verbosity: 'debug' | 'info' | 'warn' | 'error'
    'log_level'           => 'info',
    // Lockfile timeout (seconds) — abort if previous run still holds the lock.
    'lock_max_age'        => 7200,           // 2 hours
];

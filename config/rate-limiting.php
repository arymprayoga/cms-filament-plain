<?php

return [

    /*
    |--------------------------------------------------------------------------
    | API Rate Limit (Guest)
    |--------------------------------------------------------------------------
    |
    | The maximum number of requests per minute for unauthenticated (guest)
    | users accessing the API. This limit is keyed by the client's IP address.
    |
    */

    'api_per_minute' => (int) env('RATE_LIMIT_API_PER_MINUTE', 60),

    /*
    |--------------------------------------------------------------------------
    | API Rate Limit (Authenticated)
    |--------------------------------------------------------------------------
    |
    | The maximum number of requests per minute for authenticated users
    | accessing the API. This limiter is keyed by the user ID (falling back
    | to IP for guests). Defined as a separate, higher limit for use with
    | routes that require authentication.
    |
    */

    'api_auth_per_minute' => (int) env('RATE_LIMIT_API_AUTH_PER_MINUTE', 120),

    /*
    |--------------------------------------------------------------------------
    | Strict Rate Limit
    |--------------------------------------------------------------------------
    |
    | The maximum number of requests per minute for sensitive endpoints
    | such as login. This limiter is always keyed by IP address to prevent
    | brute-force attacks regardless of authentication status.
    |
    */

    'strict_per_minute' => (int) env('RATE_LIMIT_STRICT_PER_MINUTE', 5),

];

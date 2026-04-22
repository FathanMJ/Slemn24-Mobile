<?php

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

return [

    /*
    |--------------------------------------------------------------------------
    | Rate Limiter
    |--------------------------------------------------------------------------
    |
    | By default, Laravel includes a rate limiter that is applied to the routes
    | in your application. This rate limiter is configured to throttle
    | requests to your application's API routes. You may adjust these
    | values as needed based on your application's requirements.
    |
    */

    'for' => [
        'api' => [
            // Limit::perMinute(60)->by(optional(Request::user())->id ?: Request::ip()),
        ],
    ],

];
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Trusted Proxies
    |--------------------------------------------------------------------------
    |
    | Set your trusted proxies here so Laravel can correctly determine the
    | scheme (http/https) of requests arriving through a reverse proxy.
    |
    */

    'proxies' => env('TRUSTED_PROXIES', '*'),

    'headers' => [
        Illuminate\Http\Request::HEADER_X_FORWARDED_FOR,
        Illuminate\Http\Request::HEADER_X_FORWARDED_HOST,
        Illuminate\Http\Request::HEADER_X_FORWARDED_PORT,
        Illuminate\Http\Request::HEADER_X_FORWARDED_PROTO,
        Illuminate\Http\Request::HEADER_X_FORWARDED_AWS_ELB,
    ],

];

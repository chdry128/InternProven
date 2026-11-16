<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Resend API Key
    |--------------------------------------------------------------------------
    |
    | The Resend API key gives you access to Resend's API.
    |
    */

    'api_key' => env('RESEND_API_KEY', env('RESEND_KEY')),

    /*
    |--------------------------------------------------------------------------
    | Resend Routes
    |--------------------------------------------------------------------------
    |
    | This option determines whether the package registers its routes, such
    | as the webhook handler.
    |
    */

    'routes' => env('RESEND_ROUTES', true),

    /*
    |--------------------------------------------------------------------------
    | Resend Domain
    |--------------------------------------------------------------------------
    |
    | Subdomain where the package routes will be accessible from.
    |
    */

    'domain' => env('RESEND_DOMAIN', null),

    /*
    |--------------------------------------------------------------------------
    | Resend Path
    |--------------------------------------------------------------------------
    |
    | Base URI path where the package routes will be available from.
    |
    */

    'path' => env('RESEND_PATH', 'resend'),

    /*
    |--------------------------------------------------------------------------
    | Resend Webhooks
    |--------------------------------------------------------------------------
    |
    | Secret for validating incoming webhooks.
    |
    */

    'webhook' => [
        'secret' => env('RESEND_WEBHOOK_SECRET'),
        'tolerance' => env('RESEND_WEBHOOK_TOLERANCE', 300),
    ],

    'middleware' => []

];

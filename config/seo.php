<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Technical SEO & IndexNow Configuration
    |--------------------------------------------------------------------------
    */

    'canonical_domain' => env('SEO_CANONICAL_DOMAIN', 'https://internproven.in'),

    'indexnow' => [
        'enabled' => env('INDEXNOW_ENABLED', true),
        'key' => env('INDEXNOW_KEY', '4f9b2c8e1a6d4370b5c89e2f1d7a6b3c'),
        'endpoint' => env('INDEXNOW_ENDPOINT', 'https://api.indexnow.org/indexnow'),
        'host' => env('INDEXNOW_HOST', 'internproven.in'),
    ],
];

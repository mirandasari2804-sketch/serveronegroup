<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'payment_gateway' => [
        'mode' => env('PAYMENT_GATEWAY_MODE', 'simulation'),
        'key' => env('PAYMENT_GATEWAY_KEY', 'sim_key'),
        'secret' => env('PAYMENT_GATEWAY_SECRET', 'sim_secret'),
        'webhook_secret' => env('PAYMENT_GATEWAY_WEBHOOK_SECRET', 'sim_webhook_secret'),
    ],

    'provider' => [
        'mode' => env('PROVIDER_MODE', 'simulation'),
        'key' => env('PROVIDER_API_KEY', 'sim_provider_key'),
        'url' => env('PROVIDER_API_URL', 'https://api.distributor-telekomunikasi.example.com'),
    ],

];

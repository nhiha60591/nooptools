<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    /*
    | rembg (https://github.com/danielgatis/rembg) removes image backgrounds for
    | the background remover tool. The timeout must stay below the job's 85 s.
    */
    'rembg' => [
        'binary' => env('REMBG_BINARY', 'rembg'),
        'model' => env('REMBG_MODEL', 'silueta'),
        'timeout' => (int) env('REMBG_TIMEOUT', 75),
    ],

    /*
    | Daily exchange rates for the currency converter, as units per US dollar.
    | The free open.er-api.com feed needs no key but asks for attribution,
    | which the tool's page content gives.
    */
    'exchange_rates' => [
        'url' => env('EXCHANGE_RATES_URL', 'https://open.er-api.com/v6/latest/USD'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];

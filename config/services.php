<?php

return [

    'portfolio_admins' => env('VANT_ADMIN_USERS', ''),

    'mp' => ['token' => env('MP_ACCESS_TOKEN'), 'secret' => env('MP_WEBHOOK_SECRET')],
    'paypal' => ['mode' => env('PAYPAL_MODE', 'sandbox'), 'id' => env('PAYPAL_CLIENT_ID'), 'secret' => env('PAYPAL_CLIENT_SECRET')],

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

    'instagram' => [
        'graph_version' => env('INSTAGRAM_GRAPH_VERSION', 'v21.0'),
        'ig_user_id' => env('INSTAGRAM_IG_USER_ID'),
        'access_token' => env('INSTAGRAM_ACCESS_TOKEN'),
        'auto_publish' => env('INSTAGRAM_AUTO_PUBLISH_ENABLED', false),
        // Zona horaria de las fechas cargadas en el calendario (app.timezone es UTC).
        'timezone' => env('INSTAGRAM_TIMEZONE', 'America/Caracas'),
    ],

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

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];

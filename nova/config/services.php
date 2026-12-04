<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | default location for this type of information, allowing packages
    | to have a conventional place to find your various credentials.
    |
    */

    'anodyne' => [
        'links' => [
            'home' => 'https://anodyne-productions.com',
            'nova' => 'https://anodyne-productions.com/nova',
            'exchange' => 'https://anodyne-productions.com/exchange',
            'discord' => 'https://discord.gg/7WmKUks',
            'install-guide' => 'https://anodyne-productions.com/docs/3.0/installation',
            'migrate-guide' => 'https://anodyne-productions.com/docs/3.0/migrate-from-nova2',
            'update-guide' => 'https://anodyne-productions.com/docs/3.0/update',
        ],
        'api' => [
            'base-url' => env('ANODYNE_API_BASE_URL', 'https://anodyne-productions.com/api'),
            'addon-version-check' => 'addon/{+id}/latest-version',
            'latest-version' => 'nova/latest-version',
            'next-version' => 'nova/next-version',
            'register' => 'games',
        ],
        'external' => [
            'changelog' => 'nova/external-changelog',
            'content' => 'nova/external-content',
        ],
    ],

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

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'github' => [
        'api' => [
            'version' => '2022-11-28',
            'base-url' => 'https://api.github.com',
            'all-releases' => 'repos/{+id}/releases',
            'latest-release' => 'repos/{+id}/releases/latest',
        ],
    ],

];

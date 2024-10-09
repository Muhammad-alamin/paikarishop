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

    'google' => [
        'client_id' => '979963601664-n20mnqjjg08154u3lst7u0e24ifgood1.apps.googleusercontent.com',
        'client_secret' => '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',
        'redirect' => 'https://www.kraftyee.com/authorized/google/callback',
    ],

    'facebook' => [
        'client_id' => '859962775809978',
        'client_secret' => '12dc5c50871514804ac763cd09ba9d1b',
        'redirect' => 'http://localhost:8000/callback',
    ],

    'linkedin' => [
        'client_id' => '86qzw2p0xa69i6',
        'client_secret' => 'RU4e5BSvR0LmSZW7',
        'redirect' => 'http://127.0.0.1:8000/linkedin/callback',
    ],

    'github' => [
        'client_id' => env('GITHUB_CLIENT_ID'),
        'client_secret' => env('GITHUB_CLIENT_SECRET'),
        'redirect' => 'https://www.kraftyee.com/auth/github/callback',
    ],

    'stripe' => [
        'secret' => env('STRIPE_SECRET_KEY')
    ],

];

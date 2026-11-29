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

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'jitsi' => [
        'domain' => env('JITSI_DOMAIN', 'meet.jit.si'),
        'jwt_enabled' => env('JITSI_JWT_ENABLED', false),
        'app_id' => env('JITSI_APP_ID'),
        'key_id' => env('JITSI_KEY_ID'),
        'private_key' => env('JITSI_PRIVATE_KEY'),
        'private_key_path' => env('JITSI_PRIVATE_KEY_PATH'),
        'token_ttl_seconds' => env('JITSI_TOKEN_TTL_SECONDS', 3600),
    ],

    'ai' => [
        'base_url' => env('AI_BASE_URL', 'https://api.openai.com/v1'),
        'api_key' => env('AI_API_KEY'),
        'model' => env('AI_MODEL'),
        'scope_model' => env('AI_SCOPE_MODEL', env('AI_MODEL')),
        'practice' => [
            'enabled' => env('AI_PRACTICE_ENABLED', false),
            'max_questions' => env('AI_PRACTICE_MAX_QUESTIONS', 3),
            'timeout_seconds' => env('AI_PRACTICE_TIMEOUT_SECONDS', 20),
        ],
    ],

];

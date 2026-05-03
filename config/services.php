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

    'smsir' => [
        'api_key' => env('SMSIR_API_KEY'),
        'base_url' => env('SMSIR_BASE_URL', 'https://api.sms.ir/v1'),

        'otp_line_number' => env('SMSIR_OTP_LINE_NUMBER', env('SMSIR_LINE_NUMBER')),
        'otp_template_id' => env('SMSIR_OTP_TEMPLATE_ID', env('SMSIR_TEMPLATE_ID')),

        'order_line_number' => env('SMSIR_ORDER_LINE_NUMBER', env('SMSIR_LINE_NUMBER')),
        'order_template_id' => env('SMSIR_ORDER_TEMPLATE_ID', env('SMSIR_TEMPLATE_ID')),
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

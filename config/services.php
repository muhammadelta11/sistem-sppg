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

    'ocr' => [
        'enabled' => env('OCR_ENABLED', false),
        'provider' => env('OCR_PROVIDER', 'none'), // none, google_vision, aws_textract, tesseract, ocr_space
        'google_vision' => [
            'key' => env('GOOGLE_VISION_API_KEY'),
            'project_id' => env('GOOGLE_VISION_PROJECT_ID'),
        ],
        'aws_textract' => [
            'key' => env('AWS_TEXTRACT_ACCESS_KEY_ID'),
            'secret' => env('AWS_TEXTRACT_SECRET_ACCESS_KEY'),
            'region' => env('AWS_TEXTRACT_REGION', 'us-east-1'),
        ],
        'ocr_space' => [
            'api_key' => env('OCR_SPACE_API_KEY'),
            'api_url' => env('OCR_SPACE_API_URL', 'https://api.ocr.space/parse/image'),
        ],
    ],

    'whatsapp' => [
        'enabled' => env('WHATSAPP_ENABLED', false),
        'provider' => env('WHATSAPP_PROVIDER', 'none'), // none, twilio, messagebird, etc
        'twilio' => [
            'account_sid' => env('TWILIO_ACCOUNT_SID'),
            'auth_token' => env('TWILIO_AUTH_TOKEN'),
            'from' => env('TWILIO_WHATSAPP_FROM'),
        ],
    ],

];

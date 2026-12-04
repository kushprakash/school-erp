<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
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

    'bunny_storage' => [
        'api_key' => env('BUNNY_STORAGE_API_KEY'),
        'storage_zone' => env('BUNNY_STORAGE_ZONE'),
        'region' => env('BUNNY_STORAGE_REGION', 'sg'),
        'cdn_hostname' => env('BUNNY_CDN_HOSTNAME'),
    ],

    'bunny' => [
        'api_key' => env('BUNNY_STREAM_API_KEY'),
        'library_id' => env('BUNNY_LIBRARY_ID'),
        'hostname' => env('BUNNY_STREAM_HOSTNAME', 'vz-xxx.b-cdn.net'),
    ],

    'paytm' => [
        'upi' => env('PAYTM_UPI', 'paytm.s1lcife@pty'),
        'key' => env('PAYTM_MID', 'oMLHAD02125387471881'),
        'salt' => env('PAYTM_SALT', 'AAuN7izDWN5cb8A5scnUiNME+LkZqI2DWgkXlN1McoP6WZABa/KkFTiLvuPRP6/nWK8BPg/rPhb+u4QMrUEX10UsANTDbJaALcSM9b8Wk218X+55T/zOzb7xoiB+BcX8yYuYayELImXJHIgL/c7nkAnHrwUCmbM97nRbCVVRvU0ku3Tr'),
        'env' => env('PAYTM_ENV', 'production'),
    ],

    'enexa_pay' => [
        'enabled' => (bool) env('ENEXA_PAY_ENABLED', true),
        'url' => rtrim((string) env('ENEXA_PAY_URL', 'https://enexa.in/payment'), '/'),
        'key' => env('ENEXA_PAY_KEY', 'enx_26ikbxHI5T9QlbLnm3BQo3WiE3xlYgeF'),
        'secret' => env('ENEXA_PAY_SECRET', 'sec_eZnyIXJogs0DJtJ8oq9Em0GV8F83WuWuzFy9Rni0ur5XGaq5'),
    ],

    'enexa_mail' => [
        'host' => env('MAIL_HOST', 'smtp.gmail.com'),
        'port' => (int) env('MAIL_PORT', 465),
        'username' => env('MAIL_USERNAME', 'contact@enexa.in'),
        'password' => env('MAIL_PASSWORD', 'lgjuvwsxcrsdnrqf'),
        'encryption' => env('MAIL_ENCRYPTION', 'ssl'),
        'from_address' => env('MAIL_FROM_ADDRESS', 'contact@enexa.in'),
        'from_name' => env('MAIL_FROM_NAME', 'SchoolWala ERP - Enexa IT Solutions Private Limited'),
        'ehlo_domain' => env('MAIL_EHLO_DOMAIN', 'enexa.in'),
    ],

];

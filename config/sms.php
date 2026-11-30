<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default SMS Provider
    |--------------------------------------------------------------------------
    |
    | Supported: "semaphore", "twilio", "log" (test mode — writes to the log
    | channel only, no real SMS is sent).
    |
    */

    'provider' => env('SMS_PROVIDER', 'log'),

    /*
    |--------------------------------------------------------------------------
    | Global Switch
    |--------------------------------------------------------------------------
    |
    | When false, no SMS is dispatched at all (logs are still recorded as
    | "failed" with reason "SMS disabled"), allowing a clean kill switch.
    |
    */

    'enabled' => env('SMS_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Sender Name
    |--------------------------------------------------------------------------
    |
    | Semaphore: an approved alphanumeric or numeric sender ID.
    | Twilio:    an alphanumeric sender ID or a purchased Twilio number
    |            in E.164 format (e.g. +1234567890).
    |
    */

    'sender' => env('SMS_SENDER_NAME', 'MSUTCTO'),

    /*
    |--------------------------------------------------------------------------
    | Provider Credentials
    |--------------------------------------------------------------------------
    */

    'semaphore' => [
        'api_key' => env('SMS_API_KEY', ''),
        // Official Semaphore send endpoint.
        'endpoint' => env('SEMAPHORE_ENDPOINT', 'https://api.semaphore.co/api/v4/messages'),
    ],

    'twilio' => [
        'sid'    => env('TWILIO_ACCOUNT_SID', ''),
        'token'  => env('TWILIO_AUTH_TOKEN', ''),
        'from'   => env('TWILIO_FROM', env('SMS_SENDER_NAME', '')),
        // Official Twilio programmable SMS endpoint (account SID is interpolated).
        'endpoint' => env('TWILIO_ENDPOINT', 'https://api.twilio.com/2010-04-01/Accounts/%s/Messages.json'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Retry Behaviour
    |--------------------------------------------------------------------------
    */

    'retry' => [
        // Maximum sending attempts per SMS log record.
        'max_attempts' => 3,
        // Seconds to wait before a retry is allowed.
        'backoff' => 60,
    ],
];

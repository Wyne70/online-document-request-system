<?php

/*
|--------------------------------------------------------------------------
| Social OAuth Configuration (Google / Facebook)
|--------------------------------------------------------------------------
|
| Credentials come from the .env file. Social buttons are only rendered
| when the matching credentials are configured (see SocialAuthService::isConfigured).
|
*/

return [
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'), // fallback: auto-generated
    ],
    'facebook' => [
        'client_id' => env('FACEBOOK_CLIENT_ID'),
        'client_secret' => env('FACEBOOK_CLIENT_SECRET'),
        'redirect' => env('FACEBOOK_REDIRECT_URI'), // fallback: auto-generated
    ],
];

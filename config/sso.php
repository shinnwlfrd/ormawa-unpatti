<?php

return [
    'base_url' => env('SSO_BASE_URL', 'https://sso.unpatti.ac.id'),
    'client_id' => env('SSO_CLIENT_ID'),
    'client_secret' => env('SSO_CLIENT_SECRET'),
    'redirect_uri' => env('SSO_REDIRECT_URI'),

    'endpoints' => [
        'authorize' => '/oauth/authorize',
        'token' => '/oauth/token',
        'user_info' => '/api/me/roles',
        'logout' => '/api/logmeout',
        'check_user' => '/api/check-user',
    ],
];

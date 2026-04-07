<?php

return [
    'siakad' => [
        'base_url' => env('SSO_BASE_URL', 'https://sso.unpatti.ac.id'),
        'client_id' => env('SSO_CLIENT_ID'),
        'client_secret' => env('SSO_CLIENT_SECRET'),
        'redirect_uri' => env('SSO_REDIRECT_URI'),
        'scopes' => env('SSO_SCOPES', ''),
        'authorize_endpoint' => '/oauth/authorize',
        'token_endpoint' => '/oauth/token',
        'userinfo_endpoint' => '/api/me/roles',
        'logout_endpoint' => '/api/logmeout',
        'check_user_endpoint' => '/api/check-user',
    ],
];

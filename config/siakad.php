<?php

return [
    // Base URL untuk API SIAKAD UNPATTI
    // Ganti dengan URL asli saat API sudah tersedia
    'base_url' => env('SIAKAD_BASE_URL', 'https://siakad.unpatti.ac.id/api'),

    // API Key atau Token untuk mengakses SIAKAD API
    'api_key' => env('SIAKAD_API_KEY', ''),

    // Endpoints
    'endpoints' => [
        'search_students' => '/students/search',
    ],

    // Gunakan data mock jika API belum tersedia
    'use_mock' => env('SIAKAD_USE_MOCK', true),
];

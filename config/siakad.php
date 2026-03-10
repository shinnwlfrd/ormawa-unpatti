<?php

return [
    // Base URL untuk API SIAKAD UNPATTI
    // Contoh: http://siakad.test atau https://siakad.unpatti.ac.id
    'base_url' => env('SIAKAD_BASE_URL', 'http://siakad.test'),

    // API Key / Bearer Token untuk mengakses SIAKAD API
    // Kosongkan jika API tidak memerlukan auth
    'api_key' => env('SIAKAD_API_KEY', ''),

    // Endpoints
    'endpoints' => [
        // GET /api/v1/mahasiswa?filter.search={query}&page.size={limit}
        'search_students' => '/api/v1/mahasiswa',
    ],

    // Gunakan data mock jika API belum tersedia
    // Set ke false untuk menggunakan API SIAKAD asli
    'use_mock' => env('SIAKAD_USE_MOCK', true),
];

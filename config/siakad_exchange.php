<?php

return [
    'enabled' => env('SIAKAD_EXCHANGE_ENABLED', false),
    'base_url' => env('SIAKAD_EXCHANGE_BASE_URL', ''),
    'api_key' => env('SIAKAD_EXCHANGE_API_KEY', ''),
    'student_path' => env('SIAKAD_EXCHANGE_STUDENT_PATH', ''),
    'outbound_path' => env('SIAKAD_EXCHANGE_OUTBOUND_PATH', ''),
];

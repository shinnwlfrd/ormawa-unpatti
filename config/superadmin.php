<?php

/**
 * Daftar email superadmin.
 * Hardcoded di sini untuk keamanan — TIDAK disimpan di .env
 * agar tidak bisa diakses user via inspect, debug bar, atau env dump.
 *
 * Untuk menambah superadmin baru, tambahkan email SSO di array 'emails' di bawah ini.
 */
return [
    'emails' => [
        '202351051@student.unpatti.ac.id',
        'demo@demo.test',
        '202351041@student.unpatti.ac.id',
        // Tambahkan email superadmin lain di baris baru di bawah ini:
        // 'email@domain.unpatti.ac.id',
    ],
];

<?php

/*
|--------------------------------------------------------------------------
| Warna fakultas UNPATTI
|--------------------------------------------------------------------------
|
| Kode warna bendera fakultas dan pascasarjana menurut Statuta Universitas
| Pattimura (Permenristekdikti Nomor 52 Tahun 2017), Pasal 5 ayat (2).
| Urutan pencocokan kata kunci penting: nama fakultas diperiksa dari atas
| ke bawah berdasarkan kata kunci pada nama fakultas/perangkat.
|
| Catatan: Statuta menuliskan bendera FISIP berwarna kuning tetapi kode
| yang tertulis adalah #FF00FE (magenta), yang tidak konsisten dengan
| keterangan warnanya. FISIP memakai kuning keemasan #FFC400 sesuai
| arahan penggunaan warna kuning.
|
*/

return [
    'faculties' => [
        ['keywords' => ['hukum'], 'name' => 'Fakultas Hukum', 'color' => '#FF0000'],
        ['keywords' => ['sosial', 'fisip'], 'name' => 'Fakultas Ilmu Sosial dan Ilmu Politik', 'color' => '#FFC400'],
        ['keywords' => ['keguruan', 'fkip'], 'name' => 'Fakultas Keguruan dan Ilmu Pendidikan', 'color' => '#BF00FE'],
        ['keywords' => ['ekonomi'], 'name' => 'Fakultas Ekonomi dan Bisnis', 'color' => '#32CD32'],
        ['keywords' => ['pertanian'], 'name' => 'Fakultas Pertanian', 'color' => '#008000'],
        ['keywords' => ['teknik'], 'name' => 'Fakultas Teknik', 'color' => '#01008E'],
        ['keywords' => ['perikanan', 'kelautan'], 'name' => 'Fakultas Perikanan dan Ilmu Kelautan', 'color' => '#0000CE'],
        ['keywords' => ['sains dan teknologi', 'fst', 'matematika', 'mipa'], 'name' => 'Fakultas Sains dan Teknologi', 'color' => '#FF8B00'],
        ['keywords' => ['kedokteran'], 'name' => 'Fakultas Kedokteran', 'color' => '#FFFFFF'],
        ['keywords' => ['pascasarjana'], 'name' => 'Pascasarjana', 'color' => '#00BFFF'],
    ],
];

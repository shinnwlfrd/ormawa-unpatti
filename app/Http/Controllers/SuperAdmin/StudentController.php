<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use App\Services\SiakadService;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function __construct(protected SiakadService $siakadService)
    {
    }

    /**
     * Tampilkan daftar mahasiswa dari SIAKAD API.
     */
    public function index(Request $request)
    {
        $page = max(1, (int) $request->input('page', 1));
        $search = trim($request->input('search', ''));
        $pageSize = 15;

        $filters = array_filter([
            'angkatan' => $request->input('angkatan', ''),
            'prodi' => $request->input('prodi', ''),
            'fakultas' => $request->input('fakultas', ''),
        ]);

        // Fetch from SIAKAD API
        $result = $this->siakadService->listStudents($page, $pageSize, $search, 'nama_mahasiswa', $filters);
        $apiStudents = $result['data'] ?? [];

        // Fetch local dummy users (NIM starting with 9999)
        $localQuery = User::where('nim', 'like', '2026%');
        if (!empty($search)) {
            $localQuery->where(function ($q) use ($search) {
                $q->where('nim', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }
        $localUsers = $localQuery->orderBy('nim')->get();

        // Convert local users to same format as API students
        $prodiFakultasList = [
            ['prodi' => 'Teknik Informatika', 'fakultas' => 'Fakultas Teknik'],
            ['prodi' => 'Teknik Sipil', 'fakultas' => 'Fakultas Teknik'],
            ['prodi' => 'Teknik Mesin', 'fakultas' => 'Fakultas Teknik'],
            ['prodi' => 'Matematika', 'fakultas' => 'Fakultas Sains dan Teknologi'],
            ['prodi' => 'Fisika', 'fakultas' => 'Fakultas Sains dan Teknologi'],
            ['prodi' => 'Biologi', 'fakultas' => 'Fakultas Sains dan Teknologi'],
            ['prodi' => 'Kimia', 'fakultas' => 'Fakultas Sains dan Teknologi'],
            ['prodi' => 'Manajemen', 'fakultas' => 'Fakultas Ekonomi dan Bisnis'],
            ['prodi' => 'Akuntansi', 'fakultas' => 'Fakultas Ekonomi dan Bisnis'],
            ['prodi' => 'Ekonomi Pembangunan', 'fakultas' => 'Fakultas Ekonomi dan Bisnis'],
            ['prodi' => 'Ilmu Hukum', 'fakultas' => 'Fakultas Hukum'],
            ['prodi' => 'Pendidikan Dokter', 'fakultas' => 'Fakultas Kedokteran'],
            ['prodi' => 'Pend. Matematika', 'fakultas' => 'Fakultas Keguruan dan Ilmu Pendidikan'],
            ['prodi' => 'Pend. Bahasa Inggris', 'fakultas' => 'Fakultas Keguruan dan Ilmu Pendidikan'],
            ['prodi' => 'Agroteknologi', 'fakultas' => 'Fakultas Pertanian'],
            ['prodi' => 'Ilmu Kelautan', 'fakultas' => 'Fakultas Perikanan dan Ilmu Kelautan'],
            ['prodi' => 'Sosiologi', 'fakultas' => 'Fakultas Ilmu Sosial dan Ilmu Politik'],
            ['prodi' => 'Administrasi Publik', 'fakultas' => 'Fakultas Ilmu Sosial dan Ilmu Politik'],
            ['prodi' => 'Statistika', 'fakultas' => 'Fakultas Sains dan Teknologi'],
            ['prodi' => 'Farmasi', 'fakultas' => 'Fakultas Sains dan Teknologi'],
        ];

        $localStudents = $localUsers->map(function ($user, $index) use ($prodiFakultasList) {
            $pf = $prodiFakultasList[$index % count($prodiFakultasList)];

            return [
                'id' => $user->nim,
                'nim' => $user->nim,
                'name' => $user->name,
                'nama_mahasiswa' => $user->name,
                'angkatan' => substr($user->nim, 0, 4),
                'prodi' => 'Program Studi ' . $pf['prodi'],
                'fakultas' => $pf['fakultas'],
            ];
        })->toArray();

        // Merge: API students first, then local dummy
        $allStudents = array_merge($apiStudents, $localStudents);

        // Manual pagination
        $totalItems = ($result['meta']['total'] ?? count($apiStudents)) + count($localStudents);
        $offset = ($page - 1) * $pageSize;
        $pagedStudents = array_slice($allStudents, 0, $pageSize); // On page 1, show first 15

        // For proper pagination across combined data
        if (count($apiStudents) < $pageSize && $page === 1) {
            // API returned less than a full page, fill with local
            $pagedStudents = array_slice($allStudents, 0, $pageSize);
        } elseif (!empty($apiStudents)) {
            // API has enough data for this page
            $pagedStudents = $apiStudents;
        } else {
            // No API data, paginate local only
            $pagedStudents = array_slice($localStudents, $offset, $pageSize);
        }

        $totalPages = max(1, (int) ceil($totalItems / $pageSize));

        // Tahun angkatan untuk dropdown
        $currentYear = (int) date('Y');
        $angkatanOptions = [];
        for ($y = $currentYear; $y >= $currentYear - 7; $y--) {
            $angkatanOptions[] = (string) $y;
        }

        return view('superadmin.students.index', [
            'students' => $pagedStudents,
            'meta' => $result['meta'] ?? [],
            'search' => $search,
            'filters' => [
                'angkatan' => $request->input('angkatan', ''),
                'prodi' => $request->input('prodi', ''),
                'fakultas' => $request->input('fakultas', ''),
            ],
            'angkatanOptions' => $angkatanOptions,
            'fakultasOptions' => [
                'Fakultas Kedokteran',
                'Fakultas Hukum',
                'Fakultas Teknik',
                'Fakultas Ekonomi dan Bisnis',
                'Fakultas Pertanian',
                'Fakultas Perikanan dan Ilmu Kelautan',
                'Fakultas Sains dan Teknologi',
                'Fakultas Ilmu Sosial dan Ilmu Politik',
                'Fakultas Keguruan dan Ilmu Pendidikan',
            ],
            'prodiOptions' => [
                'Fakultas Sains dan Teknologi' => ['Matematika', 'Fisika', 'Kimia', 'Biologi', 'Statistika', 'Farmasi', 'Bioteknologi', 'Rekayasa Instrumentasi & Otomasi'],
                'Fakultas Teknik' => ['Teknik Sipil', 'Teknik Mesin', 'Teknik Perkapalan', 'Teknik Sistim Perkapalan', 'Teknik Industri', 'Perencanaan Wilayah & Kota', 'Teknik Geologi', 'Teknik Geofisika', 'Teknik Perminyakan', 'Teknik Kimia', 'Sistem Informasi Industri'],
                'Fakultas Ekonomi dan Bisnis' => ['Manajemen', 'Akuntansi', 'Ekonomi Pembangunan', 'Perdagangan Internasional'],
                'Fakultas Keguruan dan Ilmu Pendidikan' => ['Pend. Matematika', 'Pend. Fisika', 'Pend. Biologi', 'Pend. Kimia', 'Pend. Sejarah', 'Pend. Geografi', 'Pend. Ekonomi', 'Pend. Akuntansi', 'PPKn', 'Pend. Bahasa Indonesia', 'Pend. Bahasa Inggris', 'Pend. Bahasa Jerman', 'Penjaskesrek', 'Bimbingan Konseling', 'Pend. Luar Sekolah', 'PGSD', 'PAUD'],
                'Fakultas Hukum' => ['Ilmu Hukum'],
                'Fakultas Kedokteran' => ['Pendidikan Dokter', 'Profesi Dokter', 'Spesialis Bedah', 'Spesialis Penyakit Dalam', 'Spesialis Obgyn'],
                'Fakultas Pertanian' => ['Agroteknologi', 'Agribisnis', 'Kehutanan', 'Peternakan', 'Teknologi Hasil Pertanian', 'Ilmu Tanah', 'Penyuluhan Pertanian', 'Ilmu Lingkungan'],
                'Fakultas Perikanan dan Ilmu Kelautan' => ['Manajemen Sumberdaya Perairan', 'Ilmu Kelautan', 'Budidaya Perairan', 'Pemanfaatan SD Perikanan', 'Tek. Hasil Perikanan', 'Agrobisnis Perikanan'],
                'Fakultas Ilmu Sosial dan Ilmu Politik' => ['Sosiologi', 'Administrasi Publik', 'Ilmu Pemerintahan', 'Ilmu Komunikasi'],
            ],
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'total' => $totalItems,
        ]);
    }

    /**
     * Tampilkan detail mahasiswa dari SIAKAD API.
     */
    public function show(string $id)
    {
        $student = $this->siakadService->getStudent($id);

        if (!$student) {
            abort(404, 'Data mahasiswa tidak ditemukan.');
        }

        // Cari keanggotaan organisasi di database lokal berdasarkan NIM
        $memberships = collect();
        if (!empty($student['nim'])) {
            $user = User::where('nim', $student['nim'])->first();
            if ($user) {
                $memberships = Member::with(['organization', 'period', 'division'])
                    ->where('user_id', $user->id)
                    ->where('status', 'active')
                    ->get();
            }
        }

        return view('superadmin.students.show', [
            'student' => $student,
            'memberships' => $memberships,
        ]);
    }
}

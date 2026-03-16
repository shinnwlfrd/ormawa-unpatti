<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SiakadService
{
    protected string $baseUrl;
    protected string $apiKey;
    protected bool $useMock;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('siakad.base_url'), '/');
        $this->apiKey = config('siakad.api_key');
        $this->useMock = config('siakad.use_mock', true);
    }

    /**
     * Cari mahasiswa berdasarkan query (NIM atau Nama).
     * Mengembalikan array of ['nim' => ..., 'name' => ...]
     *
     * @param string $query — minimal 3 karakter
     * @param int $limit — jumlah hasil maksimal
     * @return array
     */
    public function searchStudents(string $query, int $limit = 10): array
    {
        if (strlen($query) < 3) {
            return [];
        }

        if ($this->useMock) {
            return $this->mockSearchStudents($query, $limit);
        }

        return $this->apiSearchStudents($query, $limit);
    }

    /**
     * Pencarian ke API SIAKAD yang sebenarnya.
     * Endpoint: GET /api/v1/mahasiswa?filter.search={query}&page.size={limit}
     */
    protected function apiSearchStudents(string $query, int $limit): array
    {
        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
            ])
                ->when($this->apiKey, function ($http) {
                    return $http->withToken($this->apiKey);
                })
                ->timeout(15)
                ->get($this->baseUrl . config('siakad.endpoints.search_students'), [
                    'filter.search' => $query,
                    'page.size' => 100, // Request more data for client-side filtering
                    'page' => 1,
                    'sort' => 'nama_mahasiswa',
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $queryLower = strtolower($query);

                // Map dari format SIAKAD API ke format internal
                return collect($data['data'] ?? [])
                    ->map(function ($student) {
                        $nim = $student['nim'] ?? null;

                        if (!$nim) {
                            return null;
                        }

                        return [
                            'nim' => $nim,
                            'name' => $student['nama_mahasiswa'] ?? $student['nama'] ?? '',
                            'prodi' => $student['program_studi']['nama'] ?? null,
                            'fakultas' => $student['fakultas']['nama'] ?? null,
                        ];
                    })
                    ->filter() // Remove nulls (students without NIM)
                    ->filter(function ($student) use ($queryLower) {
                        // Client-side filter — API mungkin tidak mendukung filter.search
                        return str_contains(strtolower($student['nim']), $queryLower)
                            || str_contains(strtolower($student['name']), $queryLower);
                    })
                    ->take($limit)
                    ->values()
                    ->toArray();
            }

            Log::warning('SIAKAD API: Non-successful response', [
                'status' => $response->status(),
                'query' => $query,
                'body' => $response->body(),
            ]);

            return [];
        } catch (\Exception $e) {
            Log::error('SIAKAD API Error', ['error' => $e->getMessage(), 'query' => $query]);
            return [];
        }
    }

    /**
     * Data mock untuk development (sebelum API SIAKAD tersedia).
     * Hapus atau set SIAKAD_USE_MOCK=false setelah API asli siap.
     */
    protected function mockSearchStudents(string $query, int $limit): array
    {
        $mockStudents = [
            ['nim' => '202351001', 'name' => 'Ahmad Fadillah'],
            ['nim' => '202351002', 'name' => 'Aisyah Putri Amelia'],
            ['nim' => '202351003', 'name' => 'Budi Santoso'],
            ['nim' => '202351004', 'name' => 'Citra Dewi Lestari'],
            ['nim' => '202351005', 'name' => 'Dimas Prasetyo'],
            ['nim' => '202351006', 'name' => 'Eka Rahmawati'],
            ['nim' => '202351007', 'name' => 'Fajar Nugroho'],
            ['nim' => '202351008', 'name' => 'Gita Puspita Sari'],
            ['nim' => '202351009', 'name' => 'Hendra Wijaya'],
            ['nim' => '202351010', 'name' => 'Indah Permatasari'],
            ['nim' => '202351011', 'name' => 'Joko Widodo Pratama'],
            ['nim' => '202351012', 'name' => 'Kartika Sari'],
            ['nim' => '202351013', 'name' => 'Lukman Hakim'],
            ['nim' => '202351014', 'name' => 'Maya Anggraini'],
            ['nim' => '202351015', 'name' => 'Noval Ardiansyah'],
            ['nim' => '202351020', 'name' => 'Putra Amanullah'],
            ['nim' => '202351021', 'name' => 'Putri Rahayu'],
            ['nim' => '202351030', 'name' => 'Rizki Putra Pratama'],
            ['nim' => '202351040', 'name' => 'Siti Nurhaliza'],
            ['nim' => '202351051', 'name' => 'Putra Ramadhan'],
            ['nim' => '202351052', 'name' => 'Putra Aditya Pratama'],
            ['nim' => '202352001', 'name' => 'Alya Safitri'],
            ['nim' => '202352002', 'name' => 'Bayu Purnomo'],
            ['nim' => '202352003', 'name' => 'Cahya Mutiara'],
            ['nim' => '202352004', 'name' => 'Dian Puspitasari'],
        ];

        $query = strtolower($query);

        return collect($mockStudents)
            ->filter(function ($student) use ($query) {
                return str_contains(strtolower($student['nim']), $query)
                    || str_contains(strtolower($student['name']), $query);
            })
            ->take($limit)
            ->values()
            ->toArray();
    }

    /**
     * List mahasiswa dari SIAKAD API dengan pagination server-side.
     *
     * @param array{angkatan?: string, id_prodi?: string, id_fakultas?: string} $filters
     * @return array{data: array, meta: array}
     */
    public function listStudents(int $page = 1, int $pageSize = 15, string $search = '', string $sort = 'nama_mahasiswa', array $filters = []): array
    {
        if ($this->useMock) {
            return $this->mockListStudents($page, $pageSize, $search);
        }

        try {
            $params = [
                'page' => $page,
                'page.size' => $pageSize,
                'sort' => $sort,
            ];

            if (!empty($search)) {
                $params['filter.search'] = $search;
            }

            if (!empty($filters['id_prodi'])) {
                $params['filter.id_prodi'] = $filters['id_prodi'];
            }

            if (!empty($filters['id_fakultas'])) {
                $params['filter.id_fakultas'] = $filters['id_fakultas'];
            }

            $response = Http::withHeaders([
                'Accept' => 'application/json',
            ])
                ->when($this->apiKey, function ($http) {
                    return $http->withToken($this->apiKey);
                })
                ->timeout(15)
                ->get($this->baseUrl . config('siakad.endpoints.search_students'), $params);

            if ($response->successful()) {
                $data = $response->json();

                $students = collect($data['data'] ?? [])
                    ->map(function ($student) {
                        return [
                            'id' => $student['id_mahasiswa'] ?? null,
                            'nim' => $student['nim'] ?? null,
                            'name' => $student['nama_mahasiswa'] ?? '',
                            'jenis_kelamin' => $student['jenis_kelamin'] ?? null,
                            'angkatan' => $student['registrasiMahasiswa'][0]['angkatan'] ?? (isset($student['nim']) ? substr($student['nim'], 0, 4) : null),
                            'prodi' => $student['program_studi']['nama'] ?? null,
                            'jurusan' => $student['jurusan']['nama'] ?? null,
                            'fakultas' => $student['fakultas']['nama'] ?? null,
                        ];
                    })
                    ->toArray();

                // Client-side filter: search
                if (!empty($search)) {
                    $searchLower = strtolower($search);
                    $students = collect($students)
                        ->filter(function ($s) use ($searchLower) {
                            return str_contains(strtolower($s['nim'] ?? ''), $searchLower)
                                || str_contains(strtolower($s['name'] ?? ''), $searchLower);
                        })
                        ->values()
                        ->toArray();
                }

                // Client-side filter: angkatan (tahun masuk, dari 4 digit awal NIM)
                if (!empty($filters['angkatan'])) {
                    $angkatan = $filters['angkatan'];
                    $students = collect($students)
                        ->filter(function ($s) use ($angkatan) {
                            return ($s['angkatan'] ?? '') == $angkatan
                                || str_starts_with($s['nim'] ?? '', $angkatan);
                        })
                        ->values()
                        ->toArray();
                }

                // Client-side filter: prodi (by name, fallback jika API filter tidak bekerja)
                if (!empty($filters['prodi']) && empty($filters['id_prodi'])) {
                    $prodiLower = strtolower($filters['prodi']);
                    $students = collect($students)
                        ->filter(fn ($s) => str_contains(strtolower($s['prodi'] ?? ''), $prodiLower))
                        ->values()
                        ->toArray();
                }

                // Client-side filter: fakultas (by name, fallback)
                if (!empty($filters['fakultas']) && empty($filters['id_fakultas'])) {
                    $fakLower = strtolower($filters['fakultas']);
                    $students = collect($students)
                        ->filter(fn ($s) => str_contains(strtolower($s['fakultas'] ?? ''), $fakLower))
                        ->values()
                        ->toArray();
                }

                $pagination = $data['meta']['pagination'] ?? [];

                return [
                    'data' => $students,
                    'meta' => [
                        'current_page' => $pagination['current_page'] ?? $page,
                        'per_page' => $pagination['per_page'] ?? $pageSize,
                        'total' => $pagination['total'] ?? count($students),
                        'last_page' => $pagination['last_page'] ?? 1,
                    ],
                ];
            }

            Log::warning('SIAKAD API listStudents: Non-successful response', [
                'status' => $response->status(),
            ]);

            return ['data' => [], 'meta' => ['current_page' => 1, 'per_page' => $pageSize, 'total' => 0]];
        } catch (\Exception $e) {
            Log::error('SIAKAD API listStudents Error', ['error' => $e->getMessage()]);
            return ['data' => [], 'meta' => ['current_page' => 1, 'per_page' => $pageSize, 'total' => 0]];
        }
    }

    /**
     * Get single mahasiswa dari SIAKAD API.
     */
    public function getStudent(string $id): ?array
    {
        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
            ])
                ->when($this->apiKey, function ($http) {
                    return $http->withToken($this->apiKey);
                })
                ->timeout(15)
                ->get($this->baseUrl . config('siakad.endpoints.search_students') . '/' . $id);

            if ($response->successful()) {
                $student = $response->json('data');

                if (!$student) {
                    return null;
                }

                return [
                    'id' => $student['id_mahasiswa'] ?? $id,
                    'nim' => $student['nim'] ?? null,
                    'name' => $student['nama_mahasiswa'] ?? '',
                    'jenis_kelamin' => $student['jenis_kelamin'] ?? null,
                    'email' => $student['email_pribadi'] ?? null,
                    'foto_url' => $student['foto_url'] ?? null,
                    'prodi' => $student['program_studi']['nama'] ?? null,
                    'jurusan' => $student['jurusan']['nama'] ?? null,
                    'fakultas' => $student['fakultas']['nama'] ?? null,
                ];
            }

            return null;
        } catch (\Exception $e) {
            Log::error('SIAKAD API getStudent Error', ['error' => $e->getMessage(), 'id' => $id]);
            return null;
        }
    }

    /**
     * Mock list students with pagination.
     *
     * @return array{data: array, meta: array}
     */
    protected function mockListStudents(int $page, int $pageSize, string $search): array
    {
        $all = $this->mockSearchStudents($search ?: '', 100);

        if (empty($search)) {
            // Return all mock data if no search
            $all = collect($this->getMockStudents())->toArray();
        }

        $total = count($all);
        $data = array_slice($all, ($page - 1) * $pageSize, $pageSize);

        return [
            'data' => $data,
            'meta' => [
                'current_page' => $page,
                'per_page' => $pageSize,
                'total' => $total,
            ],
        ];
    }

    /**
     * @return array<int, array{nim: string, name: string}>
     */
    protected function getMockStudents(): array
    {
        return [
            ['nim' => '202351001', 'name' => 'Ahmad Fadillah'],
            ['nim' => '202351002', 'name' => 'Aisyah Putri Amelia'],
            ['nim' => '202351003', 'name' => 'Budi Santoso'],
            ['nim' => '202351004', 'name' => 'Citra Dewi Lestari'],
            ['nim' => '202351005', 'name' => 'Dimas Prasetyo'],
            ['nim' => '202351006', 'name' => 'Eka Rahmawati'],
            ['nim' => '202351007', 'name' => 'Fajar Nugroho'],
            ['nim' => '202351008', 'name' => 'Gita Puspita Sari'],
            ['nim' => '202351009', 'name' => 'Hendra Wijaya'],
            ['nim' => '202351010', 'name' => 'Indah Permatasari'],
            ['nim' => '202351011', 'name' => 'Joko Widodo Pratama'],
            ['nim' => '202351012', 'name' => 'Kartika Sari'],
            ['nim' => '202351013', 'name' => 'Lukman Hakim'],
            ['nim' => '202351014', 'name' => 'Maya Anggraini'],
            ['nim' => '202351015', 'name' => 'Noval Ardiansyah'],
            ['nim' => '202351020', 'name' => 'Putra Amanullah'],
            ['nim' => '202351021', 'name' => 'Putri Rahayu'],
            ['nim' => '202351030', 'name' => 'Rizki Putra Pratama'],
            ['nim' => '202351040', 'name' => 'Siti Nurhaliza'],
            ['nim' => '202351051', 'name' => 'Putra Ramadhan'],
            ['nim' => '202351052', 'name' => 'Putra Aditya Pratama'],
            ['nim' => '202352001', 'name' => 'Alya Safitri'],
            ['nim' => '202352002', 'name' => 'Bayu Purnomo'],
            ['nim' => '202352003', 'name' => 'Cahya Mutiara'],
            ['nim' => '202352004', 'name' => 'Dian Puspitasari'],
        ];
    }
}

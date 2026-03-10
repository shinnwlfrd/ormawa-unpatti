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
}

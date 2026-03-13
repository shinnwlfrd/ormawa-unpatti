<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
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

        $result = $this->siakadService->listStudents($page, $pageSize, $search, 'nama_mahasiswa', $filters);

        // Tahun angkatan untuk dropdown
        $currentYear = (int) date('Y');
        $angkatanOptions = [];
        for ($y = $currentYear; $y >= $currentYear - 7; $y--) {
            $angkatanOptions[] = (string) $y;
        }

        return view('superadmin.students.index', [
            'students' => $result['data'],
            'meta' => $result['meta'],
            'search' => $search,
            'filters' => [
                'angkatan' => $request->input('angkatan', ''),
                'prodi' => $request->input('prodi', ''),
                'fakultas' => $request->input('fakultas', ''),
            ],
            'angkatanOptions' => $angkatanOptions,
            'currentPage' => $result['meta']['current_page'] ?? $page,
            'totalPages' => isset($result['meta']['total'], $result['meta']['per_page'])
                ? max(1, (int) ceil($result['meta']['total'] / $result['meta']['per_page']))
                : 1,
            'total' => $result['meta']['total'] ?? 0,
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

        return view('superadmin.students.show', [
            'student' => $student,
        ]);
    }
}

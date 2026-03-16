<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\WorkProgram;
use Illuminate\Http\Request;

class WorkProgramController extends Controller
{
    /**
     * Tampilkan semua program kerja dari semua organisasi aktif.
     */
    public function index(Request $request): \Illuminate\Contracts\View\View
    {
        $query = WorkProgram::with(['organization', 'period', 'divisions'])
            ->whereHas('organization', fn($q) => $q->where('is_active', true));

        // Filter by organization
        if ($request->filled('organization_id')) {
            $query->where('organization_id', $request->input('organization_id'));
        }

        // Filter by type
        if ($request->filled('program_type')) {
            $query->where('program_type', $request->input('program_type'));
        }

        // Search by title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->input('search') . '%');
        }

        $programs = $query->orderBy('organization_id')->orderBy('year', 'desc')->paginate(15)->withQueryString();

        $organizations = Organization::active()->orderBy('name')->get();

        return view('superadmin.programs.index', [
            'programs' => $programs,
            'organizations' => $organizations,
            'filters' => [
                'organization_id' => $request->input('organization_id', ''),
                'program_type' => $request->input('program_type', ''),
                'search' => $request->input('search', ''),
            ],
        ]);
    }
}

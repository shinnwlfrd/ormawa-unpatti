<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Organization;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    /**
     * Tampilkan semua divisi dari semua organisasi aktif.
     */
    public function index(Request $request): \Illuminate\Contracts\View\View
    {
        $query = Division::with(['organization', 'period'])
            ->withCount(['members' => fn($q) => $q->where('status', 'active')])
            ->whereHas('organization', fn($q) => $q->where('is_active', true));

        // Filter by organization
        if ($request->filled('organization_id')) {
            $query->where('organization_id', $request->input('organization_id'));
        }

        // Search by name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->input('search') . '%');
        }

        $divisions = $query->orderBy('organization_id')->ordered()->paginate(15)->withQueryString();

        $organizations = Organization::active()->orderBy('name')->get();

        return view('superadmin.divisions.index', [
            'divisions' => $divisions,
            'organizations' => $organizations,
            'filters' => [
                'organization_id' => $request->input('organization_id', ''),
                'search' => $request->input('search', ''),
            ],
        ]);
    }
}

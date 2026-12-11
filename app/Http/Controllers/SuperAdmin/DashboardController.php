<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Member;
use App\Models\Organization;
use App\Models\Period;
use App\Models\User;
use App\Models\WorkProgram;
use App\Services\SiakadService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(protected SiakadService $siakadService) {}

    public function dashboard(Request $request)
    {
        // Get unique period names for filter
        $periods = Period::select('name')
            ->distinct()
            ->orderBy('name', 'desc')
            ->pluck('name');

        $periodName = $request->input('period_name', $periods->first());

        // Basic Stats
        $totalOrganizations = Organization::active()->count();

        // Mahasiswa count from SIAKAD API, dengan fallback ke data lokal
        // bila API tidak tersedia; hasil API di-cache singkat agar dashboard
        // tidak membayar panggilan eksternal pada setiap muatan.
        $totalStudents = \Illuminate\Support\Facades\Cache::remember('superadmin.dashboard.total_students', 300, function () {
            $siakadResult = $this->siakadService->listStudents(1, 1);

            return $siakadResult['meta']['total'] ?? 0;
        });

        if (! $totalStudents) {
            $totalStudents = User::whereNotNull('nim')->count();
        }

        // Period-sensitive Stats
        $membersQuery = Member::active();
        $divisionsQuery = Division::query();
        $workProgramsQuery = WorkProgram::query();

        if ($periodName) {
            // Filter by periods that have this name
            $periodIds = Period::where('name', $periodName)->pluck('id');

            $membersQuery->whereIn('period_id', $periodIds);
            $divisionsQuery->whereHas('organization.periods', function ($q) {
                // Divisions don't have direct period_id usually?
                // Wait, existing migration says:
                // Schema::create('divisions', function (Blueprint $table) { $table->foreignId('organization_id')...
                // Divisions are usually static per org or linked to period?
                // Migration 2024...06_create_divisions_table.php has id, organization_id, name, description. NO period_id.
                // So Divisions are PERMANENT? Or just exist?
                // If they are permanent, period filter doesn't apply to total divisions count unless we check active members in that division?
                // Requirement: "Total Divisi"
                // Let's assume Total Divisions is global for now, or maybe based on Active Organizations.
            });
            // Actually, if Divisions don't have period_id, we can't filter them by period directly.
            // But we can just count all divisions of active organizations.

            // Work Programs DO have period_id
            $workProgramsQuery->whereIn('period_id', $periodIds);
        }

        $totalMembers = $membersQuery->count();
        $totalWorkPrograms = $workProgramsQuery->count();

        // Divisions: Since they don't have period_id, we just count all.
        // Or if we want "Active Divisions in this Period" (meaning they have members?), that's complex.
        // Let's stick to Total Divisions in the system for now.
        $totalDivisions = Division::count();

        // 10 Latest Organizations
        $latestOrganizations = Organization::active()
            ->withCount(['members' => fn ($q) => $q->where('status', 'active')])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('superadmin.dashboard', compact(
            'totalOrganizations',
            'totalStudents',
            'totalMembers',
            'totalDivisions',
            'totalWorkPrograms',
            'latestOrganizations',
            'periods',
            'periodName'
        ));
    }
}

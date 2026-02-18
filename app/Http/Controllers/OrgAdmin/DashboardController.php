<?php

namespace App\Http\Controllers\OrgAdmin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Member;
use App\Models\Organization;
use App\Models\Period;
use App\Models\WorkProgram;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        $organizationId = session('admin_organization_id');
        if (!$organizationId) {
            return redirect()->route('home')->with('error', 'Sesi organisasi tidak valid.');
        }

        $organization = Organization::findOrFail($organizationId);

        $periods = $organization->periods()->orderBy('start_date', 'desc')->get();
        $currentPeriod = $organization->getCurrentPeriod();
        $periodId = $request->input('period_id', $currentPeriod?->id);
        $selectedPeriod = $periodId ? Period::find($periodId) : $currentPeriod;

        $totalMembers = 0;
        $totalDivisions = 0;
        $totalPrograms = 0;
        $totalBudget = 0;
        $members = collect();

        if ($selectedPeriod) {
            $totalMembers = Member::where('organization_id', $organization->id)
                ->where('period_id', $selectedPeriod->id)
                ->where('status', 'active')
                ->count();

            $totalDivisions = Division::where('organization_id', $organization->id)
                ->where('period_id', $selectedPeriod->id)
                ->count();

            // Programs & Budget
            $programs = WorkProgram::with('budgetDetails')
                ->where('organization_id', $organization->id)
                ->where('period_id', $selectedPeriod->id)
                ->get();
            
            $totalPrograms = $programs->count();
            
            // Calculate total budget from budget details
            // Assuming WorkProgram hasMany BudgetDetail, and BudgetDetail has 'total_cost'
            $totalBudget = $programs->sum(function ($program) {
                return $program->budgetDetails->sum('total_cost');
            });

            // Recent Members for listing
            // Requirements: "Daftar anggota dengan role (sorted by priority)"
            $members = Member::with(['user', 'division'])
                ->where('organization_id', $organization->id)
                ->where('period_id', $selectedPeriod->id)
                ->where('status', 'active') // "Total anggota aktif" implies list might also be active only? 
                // Requirement says "Daftar anggota dengan role". Usually implies active ones.
                ->get()
                ->sortBy('role_priority')
                ->take(10); // Limit needed? Dashboard usually shows summary.
                // View doesn't seem to show member list in the code I read (Step 139), 
                // but "Quick Actions" are there.
                // Wait, Step 139 view content ENDS at line 104 with Quick Actions?
                // Let me re-read user requirement for Organization Admin Dashboard.
                // "Tampilkan: Info organisasi, Total anggota aktif, Total divisi, Total program kerja, 
                // Daftar anggota dengan role (sorted by priority)"
                // My view from Step 139 DOES NOT HAVE the Member List!
                // I need to add the member list to the view or the user requirement meant "Menu to see list".
                // "Tampilkan: ... Daftar anggota ..." implies it should be ON the dashboard.
        }

        // Format budget
        $totalBudget = 'Rp ' . number_format($totalBudget, 0, ',', '.');

        return view('admin.dashboard', compact(
            'organization',
            'periods',
            'periodId',
            'currentPeriod', // For default selection logic if needed
            'selectedPeriod', // For display name
            'totalMembers',
            'totalDivisions',
            'totalPrograms',
            'totalBudget',
            'members'
        ));
    }
}

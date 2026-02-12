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
        $organization = Organization::findOrFail($organizationId);

        $periods = $organization->periods()->orderBy('start_date', 'desc')->get();
        $currentPeriod = $organization->getCurrentPeriod();
        $periodId = $request->input('period_id', $currentPeriod?->id);
        $selectedPeriod = $periodId ? Period::find($periodId) : $currentPeriod;

        $stats = [
            'members' => 0,
            'divisions' => 0,
            'programs' => 0,
        ];

        $members = collect();

        if ($selectedPeriod) {
            $members = Member::with(['user', 'division'])
                ->where('organization_id', $organization->id)
                ->where('period_id', $selectedPeriod->id)
                ->where('status', 'active')
                ->get()
                ->sortBy('role_priority');

            $stats = [
                'members' => $members->count(),
                'divisions' => Division::where('organization_id', $organization->id)
                    ->where('period_id', $selectedPeriod->id)->count(),
                'programs' => WorkProgram::where('organization_id', $organization->id)
                    ->where('period_id', $selectedPeriod->id)->count(),
            ];
        }

        return view('admin.dashboard', compact(
            'organization',
            'periods',
            'periodId',
            'selectedPeriod',
            'stats',
            'members'
        ));
    }
}

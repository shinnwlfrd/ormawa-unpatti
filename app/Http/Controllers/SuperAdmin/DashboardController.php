<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Member;
use App\Models\Organization;
use App\Models\Period;
use App\Models\User;
use App\Models\WorkProgram;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        $periodId = $request->input('period_id');

        $totalOrganizations = Organization::active()->count();
        $totalStudents = User::count();
        $totalMembers = Member::active()->count();
        $totalDivisions = Division::count();
        $totalWorkPrograms = WorkProgram::count();

        if ($periodId) {
            $totalMembers = Member::active()->where('period_id', $periodId)->count();
            $totalDivisions = Division::where('period_id', $periodId)->count();
            $totalWorkPrograms = WorkProgram::where('period_id', $periodId)->count();
        }

        $latestOrganizations = Organization::active()
            ->withCount(['members' => fn($q) => $q->where('status', 'active')])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $periods = Period::orderBy('start_date', 'desc')->get()->unique('name');

        return view('superadmin.dashboard', compact(
            'totalOrganizations',
            'totalStudents',
            'totalMembers',
            'totalDivisions',
            'totalWorkPrograms',
            'latestOrganizations',
            'periods',
            'periodId'
        ));
    }
}

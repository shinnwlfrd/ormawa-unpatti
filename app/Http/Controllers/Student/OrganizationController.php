<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Member;
use App\Models\Organization;
use App\Models\Period;
use App\Models\WorkProgram;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    public function index(Request $request)
    {
        $query = Organization::active();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        if ($request->filled('faculty')) {
            $query->byFaculty($request->faculty);
        }

        $organizations = $query->withCount(['members' => fn($q) => $q->where('status', 'active')])
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $categories = ['BEM', 'HIMA', 'UKM', 'ORMAWA', 'KOMUNITAS', 'LAINNYA'];
        $faculties = [
            'Fakultas Hukum',
            'Fakultas Teknik',
            'Fakultas Ekonomi dan Bisnis',
            'Fakultas Pertanian',
            'Fakultas Kedokteran',
            'Fakultas Ilmu Sosial dan Ilmu Politik',
            'Fakultas Sains dan Teknologi',
            'Fakultas Perikanan dan Ilmu Kelautan',
            'Fakultas Keguruan dan Ilmu Pendidikan',
            'Pascasarjana',
            'PSDKU',
        ];

        return view('student.organizations.index', compact('organizations', 'categories', 'faculties'));
    }

    public function show(Request $request, $slug)
    {
        $organization = Organization::where('slug', $slug)->firstOrFail();

        $periods = $organization->periods()->orderBy('start_date', 'desc')->get();
        $currentPeriod = $organization->getCurrentPeriod();
        $periodId = $request->input('period_id', $currentPeriod?->id);
        $selectedPeriod = $periodId ? Period::find($periodId) : $currentPeriod;

        $members = collect();
        $divisions = collect();
        $workPrograms = collect();

        if ($selectedPeriod) {
            $members = Member::with(['user', 'division'])
                ->where('organization_id', $organization->id)
                ->where('period_id', $selectedPeriod->id)
                ->where('status', 'active')
                ->get()
                ->sortBy('role_priority');

            $divisions = Division::where('organization_id', $organization->id)
                ->where('period_id', $selectedPeriod->id)
                ->ordered()
                ->with(['members' => fn($q) => $q->where('status', 'active')->with('user')])
                ->get();

            $workPrograms = WorkProgram::with([
                'divisions',
                'priorityPrograms' => fn($q) => $q->orderBy('order'),
                'activityMatrices' => fn($q) => $q->orderBy('order'),
                'budgetDetails' => fn($q) => $q->orderBy('order'),
            ])
                ->where('organization_id', $organization->id)
                ->where('period_id', $selectedPeriod->id)
                ->get();
        }

        return view('student.organizations.show', compact(
            'organization',
            'periods',
            'periodId',
            'selectedPeriod',
            'members',
            'divisions',
            'workPrograms'
        ));
    }

    public function downloadPdf($slug, $programId)
    {
        $organization = Organization::where('slug', $slug)->firstOrFail();
        $program = WorkProgram::with([
            'organization',
            'period',
            'priorityPrograms' => fn($q) => $q->orderBy('order'),
            'activityMatrices' => fn($q) => $q->orderBy('order'),
            'budgetDetails' => fn($q) => $q->orderBy('order'),
            'divisions',
        ])->where('organization_id', $organization->id)->findOrFail($programId);

        $totalBudget = $program->budgetDetails->sum('total_cost');

        $pdf = Pdf::loadView('pdf.work-program', [
            'program' => $program,
            'totalBudget' => $totalBudget,
        ])->setPaper('a4', 'portrait');

        $filename = "Program-Kerja-" . str_replace(' ', '-', $organization->name) . "-{$program->year}.pdf";

        return $pdf->download($filename);
    }
}

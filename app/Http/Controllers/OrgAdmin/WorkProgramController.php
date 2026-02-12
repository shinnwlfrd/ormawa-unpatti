<?php

namespace App\Http\Controllers\OrgAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ActivityMatrix;
use App\Models\BudgetDetail;
use App\Models\Division;
use App\Models\Organization;
use App\Models\Period;
use App\Models\PriorityProgram;
use App\Models\WorkProgram;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class WorkProgramController extends Controller
{
    protected function getOrganization()
    {
        return Organization::findOrFail(session('admin_organization_id'));
    }

    public function index(Request $request)
    {
        $organization = $this->getOrganization();
        $currentPeriod = $organization->getCurrentPeriod();
        $periodId = $request->input('period_id', $currentPeriod?->id);

        $periods = $organization->periods()->orderBy('start_date', 'desc')->get();
        $selectedPeriod = $periodId ? Period::find($periodId) : $currentPeriod;
        $isReadOnly = $selectedPeriod?->isReadOnly() ?? false;

        $programs = collect();
        $divisions = collect();
        $filterType = $request->input('filter_type', 'all'); // all, general, division
        $filterDivisionId = $request->input('division_id');

        if ($selectedPeriod) {
            $divisions = Division::where('organization_id', $organization->id)
                ->where('period_id', $selectedPeriod->id)
                ->ordered()
                ->get();

            $query = WorkProgram::with('divisions')
                ->where('organization_id', $organization->id)
                ->where('period_id', $selectedPeriod->id);

            if ($filterType === 'general') {
                $query->where('program_type', 'general');
            } elseif ($filterType === 'division' && $filterDivisionId) {
                $query->where('program_type', 'division')
                    ->whereHas('divisions', fn($q) => $q->where('divisions.id', $filterDivisionId));
            }

            $programs = $query->orderBy('created_at', 'desc')->get();
        }

        return view('admin.programs.index', compact(
            'organization',
            'programs',
            'periods',
            'periodId',
            'selectedPeriod',
            'divisions',
            'filterType',
            'filterDivisionId',
            'isReadOnly'
        ));
    }

    public function create()
    {
        $organization = $this->getOrganization();
        $currentPeriod = $organization->getCurrentPeriod();

        if (!$currentPeriod) {
            return redirect()->route('admin.programs.index')
                ->with('error', 'Tidak ada periode aktif. Hubungi Super Admin.');
        }

        $divisions = Division::where('organization_id', $organization->id)
            ->where('period_id', $currentPeriod->id)
            ->ordered()
            ->get();

        return view('admin.programs.create', compact('organization', 'currentPeriod', 'divisions'));
    }

    public function store(Request $request)
    {
        $organization = $this->getOrganization();
        $currentPeriod = $organization->getCurrentPeriod();

        if (!$currentPeriod || $currentPeriod->isReadOnly()) {
            return redirect()->route('admin.programs.index')
                ->with('error', 'Tidak dapat membuat program kerja untuk periode yang sudah berakhir.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'program_type' => 'required|in:general,division',
            'year' => 'required|integer|min:2020|max:2099',
            'division_ids' => 'nullable|array',
            'division_ids.*' => 'exists:divisions,id',
            // Priority Programs
            'priority_programs' => 'nullable|array',
            'priority_programs.*.program_name' => 'required_with:priority_programs|string|max:255',
            'priority_programs.*.target_description' => 'required_with:priority_programs|string',
            'priority_programs.*.implementation_time' => 'required_with:priority_programs|string|max:255',
            // Activity Matrices
            'activity_matrices' => 'nullable|array',
            'activity_matrices.*.program_name' => 'required_with:activity_matrices|string|max:255',
            'activity_matrices.*.activity_name' => 'required_with:activity_matrices|string|max:255',
            'activity_matrices.*.achievement_indicator' => 'required_with:activity_matrices|string',
            'activity_matrices.*.achievement_target' => 'required_with:activity_matrices|string|max:255',
            'activity_matrices.*.implementation_time' => 'required_with:activity_matrices|string|max:255',
            'activity_matrices.*.budget' => 'nullable|numeric|min:0',
            // Budget Details
            'budget_details' => 'nullable|array',
            'budget_details.*.activity_description' => 'required_with:budget_details|string|max:255',
            'budget_details.*.volume' => 'required_with:budget_details|numeric|min:0',
            'budget_details.*.unit' => 'required_with:budget_details|string|max:50',
            'budget_details.*.total_cost' => 'required_with:budget_details|numeric|min:0',
        ]);

        $program = WorkProgram::create([
            'organization_id' => $organization->id,
            'period_id' => $currentPeriod->id,
            'program_type' => $validated['program_type'],
            'title' => $validated['title'],
            'year' => $validated['year'],
        ]);

        // Attach divisions if division-specific
        if ($validated['program_type'] === 'division' && !empty($validated['division_ids'])) {
            $program->divisions()->attach($validated['division_ids']);
        }

        // Save priority programs
        if (!empty($validated['priority_programs'])) {
            foreach ($validated['priority_programs'] as $index => $pp) {
                PriorityProgram::create([
                    'work_program_id' => $program->id,
                    'program_name' => $pp['program_name'],
                    'target_description' => $pp['target_description'],
                    'implementation_time' => $pp['implementation_time'],
                    'order' => $index + 1,
                ]);
            }
        }

        // Save activity matrices
        if (!empty($validated['activity_matrices'])) {
            foreach ($validated['activity_matrices'] as $index => $am) {
                ActivityMatrix::create([
                    'work_program_id' => $program->id,
                    'program_name' => $am['program_name'],
                    'activity_name' => $am['activity_name'],
                    'achievement_indicator' => $am['achievement_indicator'],
                    'achievement_target' => $am['achievement_target'],
                    'implementation_time' => $am['implementation_time'],
                    'budget' => $am['budget'] ?? 0,
                    'order' => $index + 1,
                ]);
            }
        }

        // Save budget details
        if (!empty($validated['budget_details'])) {
            foreach ($validated['budget_details'] as $index => $bd) {
                BudgetDetail::create([
                    'work_program_id' => $program->id,
                    'activity_description' => $bd['activity_description'],
                    'volume' => $bd['volume'],
                    'unit' => $bd['unit'],
                    'total_cost' => $bd['total_cost'],
                    'order' => $index + 1,
                ]);
            }
        }

        ActivityLog::log('create_work_program', "Membuat program kerja: {$program->title}", $organization->id);

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program kerja berhasil dibuat.');
    }

    public function edit($id)
    {
        $organization = $this->getOrganization();
        $program = WorkProgram::with([
            'divisions',
            'priorityPrograms' => fn($q) => $q->orderBy('order'),
            'activityMatrices' => fn($q) => $q->orderBy('order'),
            'budgetDetails' => fn($q) => $q->orderBy('order'),
            'period',
        ])->findOrFail($id);

        if ($program->organization_id !== $organization->id) {
            abort(403);
        }

        $divisions = Division::where('organization_id', $organization->id)
            ->where('period_id', $program->period_id)
            ->ordered()
            ->get();

        $isReadOnly = $program->period->isReadOnly();

        return view('admin.programs.edit', compact('organization', 'program', 'divisions', 'isReadOnly'));
    }

    public function update(Request $request, $id)
    {
        $organization = $this->getOrganization();
        $program = WorkProgram::with('period')->findOrFail($id);

        if ($program->organization_id !== $organization->id) {
            abort(403);
        }

        if ($program->period->isReadOnly()) {
            return back()->with('error', 'Tidak dapat mengubah program kerja dari periode yang sudah berakhir.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'program_type' => 'required|in:general,division',
            'year' => 'required|integer|min:2020|max:2099',
            'division_ids' => 'nullable|array',
            'division_ids.*' => 'exists:divisions,id',
            'priority_programs' => 'nullable|array',
            'priority_programs.*.program_name' => 'required_with:priority_programs|string|max:255',
            'priority_programs.*.target_description' => 'required_with:priority_programs|string',
            'priority_programs.*.implementation_time' => 'required_with:priority_programs|string|max:255',
            'activity_matrices' => 'nullable|array',
            'activity_matrices.*.program_name' => 'required_with:activity_matrices|string|max:255',
            'activity_matrices.*.activity_name' => 'required_with:activity_matrices|string|max:255',
            'activity_matrices.*.achievement_indicator' => 'required_with:activity_matrices|string',
            'activity_matrices.*.achievement_target' => 'required_with:activity_matrices|string|max:255',
            'activity_matrices.*.implementation_time' => 'required_with:activity_matrices|string|max:255',
            'activity_matrices.*.budget' => 'nullable|numeric|min:0',
            'budget_details' => 'nullable|array',
            'budget_details.*.activity_description' => 'required_with:budget_details|string|max:255',
            'budget_details.*.volume' => 'required_with:budget_details|numeric|min:0',
            'budget_details.*.unit' => 'required_with:budget_details|string|max:50',
            'budget_details.*.total_cost' => 'required_with:budget_details|numeric|min:0',
        ]);

        $program->update([
            'title' => $validated['title'],
            'program_type' => $validated['program_type'],
            'year' => $validated['year'],
        ]);

        // Sync divisions
        if ($validated['program_type'] === 'division') {
            $program->divisions()->sync($validated['division_ids'] ?? []);
        } else {
            $program->divisions()->detach();
        }

        // Rebuild priority programs
        $program->priorityPrograms()->delete();
        if (!empty($validated['priority_programs'])) {
            foreach ($validated['priority_programs'] as $index => $pp) {
                PriorityProgram::create([
                    'work_program_id' => $program->id,
                    'program_name' => $pp['program_name'],
                    'target_description' => $pp['target_description'],
                    'implementation_time' => $pp['implementation_time'],
                    'order' => $index + 1,
                ]);
            }
        }

        // Rebuild activity matrices
        $program->activityMatrices()->delete();
        if (!empty($validated['activity_matrices'])) {
            foreach ($validated['activity_matrices'] as $index => $am) {
                ActivityMatrix::create([
                    'work_program_id' => $program->id,
                    'program_name' => $am['program_name'],
                    'activity_name' => $am['activity_name'],
                    'achievement_indicator' => $am['achievement_indicator'],
                    'achievement_target' => $am['achievement_target'],
                    'implementation_time' => $am['implementation_time'],
                    'budget' => $am['budget'] ?? 0,
                    'order' => $index + 1,
                ]);
            }
        }

        // Rebuild budget details
        $program->budgetDetails()->delete();
        if (!empty($validated['budget_details'])) {
            foreach ($validated['budget_details'] as $index => $bd) {
                BudgetDetail::create([
                    'work_program_id' => $program->id,
                    'activity_description' => $bd['activity_description'],
                    'volume' => $bd['volume'],
                    'unit' => $bd['unit'],
                    'total_cost' => $bd['total_cost'],
                    'order' => $index + 1,
                ]);
            }
        }

        ActivityLog::log('update_work_program', "Memperbarui program kerja: {$program->title}", $organization->id);

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program kerja berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $organization = $this->getOrganization();
        $program = WorkProgram::findOrFail($id);

        if ($program->organization_id !== $organization->id) {
            abort(403);
        }

        $title = $program->title;
        $program->delete();

        ActivityLog::log('delete_work_program', "Menghapus program kerja: {$title}", $organization->id);

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program kerja berhasil dihapus.');
    }

    public function generatePDF($id)
    {
        $organization = $this->getOrganization();
        $program = WorkProgram::with([
            'organization',
            'period',
            'priorityPrograms' => fn($q) => $q->orderBy('order'),
            'activityMatrices' => fn($q) => $q->orderBy('order'),
            'budgetDetails' => fn($q) => $q->orderBy('order'),
            'divisions',
        ])->findOrFail($id);

        if ($program->organization_id !== $organization->id) {
            abort(403);
        }

        $totalBudget = $program->budgetDetails->sum('total_cost');

        $pdf = Pdf::loadView('pdf.work-program', [
            'program' => $program,
            'totalBudget' => $totalBudget,
        ])
            ->setPaper('a4', 'portrait');

        $filename = "Program-Kerja-" . str_replace(' ', '-', $program->organization->name) . "-{$program->year}.pdf";

        return $pdf->download($filename);
    }
}

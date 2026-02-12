<?php

namespace App\Http\Controllers\OrgAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Division;
use App\Models\Organization;
use App\Models\Period;
use Illuminate\Http\Request;

class DivisionController extends Controller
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

        $divisions = collect();
        if ($selectedPeriod) {
            $divisions = Division::where('organization_id', $organization->id)
                ->where('period_id', $selectedPeriod->id)
                ->ordered()
                ->withCount(['members' => fn($q) => $q->where('status', 'active')])
                ->get();
        }

        return view('admin.divisions.index', compact(
            'organization',
            'divisions',
            'periods',
            'periodId',
            'selectedPeriod'
        ));
    }

    public function create()
    {
        $organization = $this->getOrganization();
        $currentPeriod = $organization->getCurrentPeriod();
        $periods = $organization->periods()
            ->where('end_date', '>=', now())
            ->orderBy('start_date', 'desc')
            ->get();

        return view('admin.divisions.create', compact('organization', 'periods', 'currentPeriod'));
    }

    public function store(Request $request)
    {
        $organization = $this->getOrganization();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'period_id' => 'required|exists:periods,id',
        ], [
            'name.required' => 'Nama divisi harus diisi.',
            'period_id.required' => 'Periode harus dipilih.',
        ]);

        $maxOrder = Division::where('organization_id', $organization->id)
            ->where('period_id', $validated['period_id'])
            ->max('order') ?? 0;

        $division = Division::create([
            'organization_id' => $organization->id,
            'period_id' => $validated['period_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'order' => $maxOrder + 1,
        ]);

        ActivityLog::log('create_division', "Membuat divisi: {$division->name}", $organization->id);

        return redirect()->route('admin.divisions.index')
            ->with('success', 'Divisi berhasil dibuat.');
    }

    public function edit($id)
    {
        $organization = $this->getOrganization();
        $division = Division::with('period')->findOrFail($id);

        if ($division->organization_id !== $organization->id) {
            abort(403);
        }

        return view('admin.divisions.edit', compact('organization', 'division'));
    }

    public function update(Request $request, $id)
    {
        $organization = $this->getOrganization();
        $division = Division::findOrFail($id);

        if ($division->organization_id !== $organization->id) {
            abort(403);
        }

        if ($division->period->isReadOnly()) {
            return back()->with('error', 'Tidak dapat mengubah divisi dari periode yang sudah berakhir.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $division->update($validated);

        ActivityLog::log('update_division', "Memperbarui divisi: {$division->name}", $organization->id);

        return redirect()->route('admin.divisions.index')
            ->with('success', 'Divisi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $organization = $this->getOrganization();
        $division = Division::findOrFail($id);

        if ($division->organization_id !== $organization->id) {
            abort(403);
        }

        // Set members' division_id to null
        $division->members()->update(['division_id' => null]);

        $name = $division->name;
        $division->delete();

        ActivityLog::log('delete_division', "Menghapus divisi: {$name}", $organization->id);

        return redirect()->route('admin.divisions.index')
            ->with('success', 'Divisi berhasil dihapus.');
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer|exists:divisions,id',
        ]);

        foreach ($request->order as $index => $id) {
            Division::where('id', $id)->update(['order' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }
}

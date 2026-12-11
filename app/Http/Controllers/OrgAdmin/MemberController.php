<?php

namespace App\Http\Controllers\OrgAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Division;
use App\Models\Member;
use App\Models\Organization;
use App\Models\Period;
use App\Models\User;
use App\Rules\UniqueOrgRole;
use App\Services\SiakadService;
use Illuminate\Http\Request;

class MemberController extends Controller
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

        $members = collect();
        $selectedPeriod = null;
        $isReadOnly = false;

        if ($periodId) {
            $selectedPeriod = Period::find($periodId);
            $isReadOnly = $selectedPeriod?->isReadOnly() ?? false;

            $query = Member::with(['user', 'division'])
                ->where('organization_id', $organization->id)
                ->where('period_id', $periodId);

            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function ($q) use ($search) {
                    $q->where('nim', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            }

            if ($request->filled('role')) {
                $query->where('role', $request->input('role'));
            }

            $members = $query->get()->sortBy('role_priority');
        }

        return view('admin.members.index', compact(
            'organization',
            'members',
            'periods',
            'periodId',
            'selectedPeriod',
            'isReadOnly'
        ));
    }

    public function create()
    {
        $organization = $this->getOrganization();
        $currentPeriod = $organization->getCurrentPeriod();

        // Only show periods that have NOT ended yet (not read-only)
        $periods = $organization->periods()
            ->where('end_date', '>=', now())
            ->orderBy('start_date', 'desc')
            ->get();

        $divisions = Division::where('organization_id', $organization->id)
            ->when($currentPeriod, fn ($q) => $q->where('period_id', $currentPeriod->id))
            ->ordered()
            ->get();
        $roles = Member::ROLE_LABELS;

        return view('admin.members.create', compact('organization', 'periods', 'divisions', 'roles', 'currentPeriod'));
    }

    public function store(Request $request)
    {
        $organization = $this->getOrganization();

        $validated = $request->validate([
            'nim' => 'required|string|max:50',
            'student_name' => 'nullable|string|max:255',
            'period_id' => 'required|exists:periods,id',
            'role' => [
                'required',
                'in:ketua,wakil_ketua,sekretaris,bendahara,ketua_bidang,koordinator,anggota',
                new UniqueOrgRole($organization->id, $request->period_id, $request->division_id),
            ],
            'division_id' => 'nullable|exists:divisions,id',
            'join_date' => 'required|date',
        ], [
            'nim.required' => 'Pilih mahasiswa dari pencarian terlebih dahulu.',
            'period_id.required' => 'Periode harus dipilih.',
            'role.required' => 'Jabatan harus dipilih.',
            'join_date.required' => 'Tanggal bergabung harus diisi.',
        ]);

        // Check period is not past (read-only)
        $period = Period::findOrFail($validated['period_id']);
        if ($period->isReadOnly()) {
            return back()->with('error', 'Tidak dapat menambah anggota ke periode yang sudah berakhir.');
        }

        $nimEmail = $validated['nim'].'@student.unpatti.ac.id';

        // Nama mahasiswa berasal dari hasil pencarian SIAKAD pada formulir.
        // Endpoint SSO lama `/api/check-user` tidak ada di provider (404),
        // jadi bila nama tidak ikut terkirim, cari sekali lagi dari SIAKAD
        // berdasarkan NIM sebelum memakai nama cadangan.
        $studentName = $validated['student_name'] ?? null;

        if (! $studentName) {
            $siakadResults = app(SiakadService::class)->searchStudents($validated['nim'], 5);
            $studentName = collect($siakadResults)->firstWhere('nim', $validated['nim'])['name'] ?? null;
        }

        $studentName ??= 'Mahasiswa '.$validated['nim'];

        // Create or find user
        $user = User::firstOrCreate(
            ['nim' => $validated['nim']],
            [
                'sso_id' => 'manual_'.$validated['nim'],
                'email' => $nimEmail,
                'name' => $studentName,
            ]
        );

        // Check if already member in this period
        $existingMember = Member::where('organization_id', $organization->id)
            ->where('period_id', $validated['period_id'])
            ->where('user_id', $user->id)
            ->first();

        if ($existingMember) {
            return back()->with('error', 'Mahasiswa sudah terdaftar sebagai anggota di periode ini.');
        }

        Member::create([
            'organization_id' => $organization->id,
            'period_id' => $validated['period_id'],
            'user_id' => $user->id,
            'nim' => $validated['nim'],
            'role' => $validated['role'],
            'division_id' => $validated['division_id'],
            'status' => 'active',
            'join_date' => $validated['join_date'],
        ]);

        ActivityLog::log('add_member', "Menambah anggota: {$user->name} sebagai ".Member::ROLE_LABELS[$validated['role']], $organization->id);

        return redirect()->route('admin.members.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    /**
     * AJAX: Cari mahasiswa dari SIAKAD berdasarkan NIM atau Nama.
     */
    public function searchStudents(Request $request)
    {
        $query = $request->input('q', '');

        if (strlen($query) < 3) {
            return response()->json([]);
        }

        $siakadService = app(SiakadService::class);
        $results = $siakadService->searchStudents($query, 10);

        return response()->json($results);
    }

    /**
     * Tampilkan form tambah anggota secara massal (bulk add).
     */
    public function bulkCreate()
    {
        $organization = $this->getOrganization();
        $currentPeriod = $organization->getCurrentPeriod();

        $periods = $organization->periods()
            ->where('end_date', '>=', now())
            ->orderBy('start_date', 'desc')
            ->get();

        $divisions = Division::where('organization_id', $organization->id)
            ->when($currentPeriod, fn ($q) => $q->where('period_id', $currentPeriod->id))
            ->ordered()
            ->get();

        $roles = Member::ROLE_LABELS;

        return view('admin.members.bulk-create', compact('organization', 'periods', 'divisions', 'roles'));
    }

    /**
     * Simpan banyak anggota sekaligus (bulk store).
     */
    public function bulkStore(Request $request)
    {
        $organization = $this->getOrganization();

        $validated = $request->validate([
            'period_id' => 'required|exists:periods,id',
            'members' => 'required|array|min:1',
            'members.*.nim' => 'required|string|max:50',
            'members.*.name' => 'required|string|max:255',
            'members.*.role' => 'required|in:ketua,wakil_ketua,sekretaris,bendahara,ketua_bidang,koordinator,anggota',
            'members.*.division_id' => 'nullable|exists:divisions,id',
        ], [
            'members.required' => 'Pilih minimal satu mahasiswa.',
            'members.min' => 'Pilih minimal satu mahasiswa.',
        ]);

        // Check period is not past
        $period = Period::findOrFail($validated['period_id']);
        if ($period->isReadOnly()) {
            return back()->with('error', 'Tidak dapat menambah anggota ke periode yang sudah berakhir.');
        }

        $added = 0;
        $skipped = [];

        foreach ($validated['members'] as $memberData) {
            $nimEmail = $memberData['nim'].'@student.unpatti.ac.id';

            // Create or find user
            $user = User::firstOrCreate(
                ['nim' => $memberData['nim']],
                [
                    'sso_id' => 'siakad_'.$memberData['nim'],
                    'email' => $nimEmail,
                    'name' => $memberData['name'],
                ]
            );

            // Check duplicate
            $exists = Member::where('organization_id', $organization->id)
                ->where('period_id', $validated['period_id'])
                ->where('user_id', $user->id)
                ->exists();

            if ($exists) {
                $skipped[] = $memberData['name'].' ('.$memberData['nim'].')';

                continue;
            }

            Member::create([
                'organization_id' => $organization->id,
                'period_id' => $validated['period_id'],
                'user_id' => $user->id,
                'nim' => $memberData['nim'],
                'role' => $memberData['role'],
                'division_id' => $memberData['division_id'] ?? null,
                'status' => 'active',
                'join_date' => now(),
            ]);

            $added++;
        }

        ActivityLog::log('bulk_add_members', "Menambah {$added} anggota secara massal", $organization->id);

        $message = "{$added} anggota berhasil ditambahkan.";
        if (! empty($skipped)) {
            $message .= ' Dilewati (sudah terdaftar): '.implode(', ', $skipped);
        }

        return redirect()->route('admin.members.index')
            ->with('success', $message);
    }

    public function edit($id)
    {
        $organization = $this->getOrganization();
        $member = Member::with(['user', 'division', 'period'])->findOrFail($id);

        if ($member->organization_id !== $organization->id) {
            abort(403);
        }

        // Check if period is read-only
        if ($member->period->isReadOnly()) {
            return back()->with('error', 'Tidak dapat mengedit anggota dari periode yang sudah berakhir.');
        }

        $divisions = Division::where('organization_id', $organization->id)
            ->where('period_id', $member->period_id)
            ->ordered()
            ->get();
        $roles = Member::ROLE_LABELS;

        return view('admin.members.edit', compact('member', 'organization', 'divisions', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $organization = $this->getOrganization();
        $member = Member::findOrFail($id);

        if ($member->organization_id !== $organization->id) {
            abort(403);
        }

        $period = Period::findOrFail($member->period_id);
        if ($period->isReadOnly()) {
            return back()->with('error', 'Tidak dapat mengubah anggota dari periode yang sudah berakhir.');
        }

        $validated = $request->validate([
            'role' => [
                'required',
                'in:ketua,wakil_ketua,sekretaris,bendahara,ketua_bidang,koordinator,anggota',
                new UniqueOrgRole($organization->id, $member->period_id, $request->division_id, $member->id),
            ],
            'division_id' => 'nullable|exists:divisions,id',
        ]);

        $member->update($validated);

        ActivityLog::log('update_member', "Memperbarui anggota: {$member->user->name}", $organization->id);

        return redirect()->route('admin.members.index')
            ->with('success', 'Anggota berhasil diperbarui.');
    }

    /**
     * Mengeluarkan anggota — tidak menghapus, hanya ubah status menjadi 'keluar'.
     */
    public function remove(Request $request, $id)
    {
        $organization = $this->getOrganization();
        $member = Member::with('user')->findOrFail($id);

        if ($member->organization_id !== $organization->id) {
            abort(403);
        }

        $validated = $request->validate([
            'exit_reason' => 'nullable|string|max:1000',
        ]);

        $member->update([
            'status' => 'keluar',
            'exit_date' => now(),
            'exit_reason' => $validated['exit_reason'] ?? null,
        ]);

        ActivityLog::log('remove_member', "Mengeluarkan anggota: {$member->user->name}", $organization->id);

        return redirect()->route('admin.members.index')
            ->with('success', 'Anggota berhasil dikeluarkan.');
    }

    /**
     * Destroy redirects to remove — we never truly delete members.
     */
    public function destroy($id)
    {
        return $this->remove(request(), $id);
    }
}

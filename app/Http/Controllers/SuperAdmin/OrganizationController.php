<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Division;
use App\Models\Member;
use App\Models\Organization;
use App\Models\OrganizationAdmin;
use App\Models\Period;
use App\Models\WorkProgram;
use App\Services\ImageService;
use App\Services\SSOService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrganizationController extends Controller
{
    protected ImageService $imageService;
    protected SSOService $ssoService;

    const CATEGORIES = ['BEM', 'HIMA', 'UKM', 'DPM', 'MPM', 'BPM', 'SEMA', 'DEMA', 'FORKOMAWA', 'ORMAWA', 'KOMUNITAS', 'LAINNYA'];

    public function __construct(ImageService $imageService, SSOService $ssoService)
    {
        $this->imageService = $imageService;
        $this->ssoService = $ssoService;
    }

    public function index(Request $request)
    {
        $query = Organization::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        $organizations = $query->withCount(['members' => fn($q) => $q->where('status', 'active')])
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $categories = self::CATEGORIES;

        return view('superadmin.organizations.index', compact('organizations', 'categories'));
    }

    public function create()
    {
        $categories = self::CATEGORIES;
        return view('superadmin.organizations.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $categoryList = implode(',', self::CATEGORIES);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:organizations,name',
            'category' => "required|in:{$categoryList}",
            'faculty' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|max:5120',
            'admin_emails' => 'nullable|array',
            'admin_emails.*' => 'nullable|email',
        ], [
            'name.required' => 'Nama organisasi harus diisi.',
            'name.unique' => 'Nama organisasi sudah digunakan.',
            'category.required' => 'Kategori harus dipilih.',
            'logo.image' => 'Logo harus berupa file gambar.',
            'logo.max' => 'Ukuran logo maksimal 5MB.',
        ]);

        // Verify admin emails via SSO
        $validAdminEmails = [];
        $invalidEmails = [];
        if (!empty($validated['admin_emails'])) {
            foreach ($validated['admin_emails'] as $email) {
                if (!empty($email)) {
                    $ssoCheck = $this->ssoService->checkUser($email);
                    if ($ssoCheck) {
                        $validAdminEmails[] = [
                            'email' => $email,
                            'name' => $ssoCheck['name'] ?? $email,
                        ];
                    } else {
                        $invalidEmails[] = $email;
                    }
                }
            }
        }

        if (!empty($invalidEmails)) {
            return back()->withInput()
                ->with('error', 'Email berikut bukan akun SSO UNPATTI yang valid: ' . implode(', ', $invalidEmails));
        }

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $this->imageService->handleLogoUpload($request->file('logo'));
        }

        $organization = Organization::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'category' => $validated['category'],
            'faculty' => $validated['faculty'] ?? null,
            'description' => $validated['description'] ?? null,
            'logo' => $logoPath,
        ]);

        // Create default period
        $currentYear = date('Y');
        $nextYear = $currentYear + 1;
        Period::create([
            'organization_id' => $organization->id,
            'name' => "{$currentYear}/{$nextYear}",
            'start_date' => "{$currentYear}-01-01",
            'end_date' => "{$nextYear}-12-31",
            'is_active' => true,
        ]);

        // Assign verified admin emails
        foreach ($validAdminEmails as $admin) {
            OrganizationAdmin::create([
                'organization_id' => $organization->id,
                'sso_email' => $admin['email'],
                'sso_name' => $admin['name'],
                'is_active' => true,
                'assigned_at' => now(),
            ]);
        }

        ActivityLog::log('create_organization', "Membuat organisasi: {$organization->name}", $organization->id);

        return redirect()->route('superadmin.organizations.index')
            ->with('success', 'Organisasi berhasil dibuat.');
    }

    public function show($id)
    {
        return $this->view($id, request());
    }

    public function view($id, Request $request = null)
    {
        $request = $request ?? request();
        $organization = Organization::with(['admins'])->findOrFail($id);
        $periods = $organization->periods()->orderBy('start_date', 'desc')->get();

        $periodId = $request->input('period_id', $organization->getCurrentPeriod()?->id);
        $currentPeriod = $periodId ? Period::find($periodId) : null;

        $members = collect();
        $divisions = collect();
        $workPrograms = collect();
        $stats = ['members' => 0, 'divisions' => 0, 'programs' => 0];

        if ($currentPeriod) {
            $members = Member::with(['user', 'division'])
                ->where('organization_id', $organization->id)
                ->where('period_id', $currentPeriod->id)
                ->get()
                ->sortBy('role_priority');

            $divisions = Division::where('organization_id', $organization->id)
                ->where('period_id', $currentPeriod->id)
                ->ordered()
                ->withCount(['members' => fn($q) => $q->where('status', 'active')])
                ->get();

            $workPrograms = WorkProgram::where('organization_id', $organization->id)
                ->where('period_id', $currentPeriod->id)
                ->get();

            $stats = [
                'members' => $members->where('status', 'active')->count(),
                'divisions' => $divisions->count(),
                'programs' => $workPrograms->count(),
            ];
        }

        return view('superadmin.organizations.show', compact(
            'organization',
            'periods',
            'periodId',
            'currentPeriod',
            'members',
            'divisions',
            'workPrograms',
            'stats'
        ));
    }

    public function edit($id)
    {
        $organization = Organization::with('admins')->findOrFail($id);
        $categories = self::CATEGORIES;
        return view('superadmin.organizations.edit', compact('organization', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $organization = Organization::findOrFail($id);
        $categoryList = implode(',', self::CATEGORIES);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:organizations,name,' . $id,
            'category' => "required|in:{$categoryList}",
            'faculty' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|max:5120',
            'admin_emails' => 'nullable|array',
            'admin_emails.*' => 'nullable|email',
        ]);

        // Verify admin emails via SSO
        $validAdminEmails = [];
        $invalidEmails = [];
        if (!empty($validated['admin_emails'])) {
            foreach ($validated['admin_emails'] as $email) {
                if (!empty($email)) {
                    $ssoCheck = $this->ssoService->checkUser($email);
                    if ($ssoCheck) {
                        $validAdminEmails[] = [
                            'email' => $email,
                            'name' => $ssoCheck['name'] ?? $email,
                        ];
                    } else {
                        $invalidEmails[] = $email;
                    }
                }
            }
        }

        if (!empty($invalidEmails)) {
            return back()->withInput()
                ->with('error', 'Email berikut bukan akun SSO UNPATTI yang valid: ' . implode(', ', $invalidEmails));
        }

        if ($request->hasFile('logo')) {
            $this->imageService->deleteOldLogo($organization->logo);
            $organization->logo = $this->imageService->handleLogoUpload($request->file('logo'));
        }

        $organization->update([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'faculty' => $validated['faculty'] ?? null,
            'description' => $validated['description'] ?? null,
            'logo' => $organization->logo,
        ]);

        // Update admins: remove all, re-add verified
        $organization->admins()->delete();
        foreach ($validAdminEmails as $admin) {
            OrganizationAdmin::create([
                'organization_id' => $organization->id,
                'sso_email' => $admin['email'],
                'sso_name' => $admin['name'],
                'is_active' => true,
                'assigned_at' => now(),
            ]);
        }

        ActivityLog::log('update_organization', "Memperbarui organisasi: {$organization->name}", $organization->id);

        return redirect()->route('superadmin.organizations.index')
            ->with('success', 'Organisasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $organization = Organization::findOrFail($id);
        $name = $organization->name;

        $organization->delete(); // Soft delete

        ActivityLog::log('delete_organization', "Menghapus organisasi: {$name}");

        return redirect()->route('superadmin.organizations.index')
            ->with('success', 'Organisasi berhasil dihapus.');
    }
}

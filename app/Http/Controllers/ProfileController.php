<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\OrganizationAdmin;
use App\Models\User;
use App\Services\SiakadService;
use App\Services\SSOService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProfileController extends Controller
{
    /**
     * Halaman profil akun SSO sekaligus pusat navigasi area aplikasi.
     *
     * Data identitas berasal dari SSO dan hanya ditampilkan. Dari halaman
     * ini pengguna berpindah ke area yang boleh diakses rolenya dan memilih
     * organisasi aktif untuk area admin organisasi. Tidak ada lagi halaman
     * pemilih role/organisasi yang memaksa pengguna memilih sebelum masuk.
     */
    public function __invoke(Request $request, SiakadService $siakadService, SSOService $ssoService): View
    {
        $user = User::find($request->session()->get('user_id'))
            ?? User::where('email', $request->session()->get('user_email'))->first();

        $availableRoles = $request->session()->get('available_roles', []);
        if ($availableRoles === [] && $request->session()->get('user_role')) {
            $availableRoles = [$request->session()->get('user_role')];
        }

        $isSuperAdmin = in_array('super_admin', $availableRoles, true);
        $isOrgAdmin = in_array('org_admin', $availableRoles, true);
        $isStudent = in_array('student', $availableRoles, true);

        $assignedOrgIds = $isOrgAdmin
            ? OrganizationAdmin::where('sso_email', $user?->email ?? $request->session()->get('user_email'))
                ->where('is_active', true)
                ->pluck('organization_id')
                ->all()
            : [];

        // Admin organisasi yang haknya berasal dari role SSO tanpa penugasan
        // organisasi lokal tidak memiliki batas organisasi lokal, karena
        // payload SSO per aplikasi memang tidak membawa konteks organisasi.
        $ssoMappedRoles = $request->session()->get('sso_mapped_roles', []);
        $isOrgAdminFromSso = in_array('org_admin', $ssoMappedRoles, true);
        $restrictToAssignedOrganizations = $assignedOrgIds !== [] || ! $isOrgAdminFromSso;

        $manageableOrganizations = match (true) {
            $isSuperAdmin => Organization::where('is_active', true)->orderBy('name')->get(),
            $isOrgAdmin && $restrictToAssignedOrganizations => Organization::whereIn('id', $assignedOrgIds)->where('is_active', true)->orderBy('name')->get(),
            $isOrgAdmin => Organization::where('is_active', true)->orderBy('name')->get(),
            default => collect(),
        };

        $selectedOrganizationId = $request->session()->get('admin_organization_id');
        $selectedOrganization = $selectedOrganizationId
            ? $manageableOrganizations->firstWhere('id', (int) $selectedOrganizationId)
            : null;

        $roleLabels = [
            'super_admin' => 'Super Admin',
            'org_admin' => 'Admin Organisasi',
            'student' => 'Mahasiswa',
        ];

        // SSO tidak mengirim fakultas/program studi; data itu berasal dari
        // API SIAKAD berdasarkan NIM dan di-cache singkat per pengguna.
        $siakadStudent = null;
        $nim = $user?->nim;
        if ($nim) {
            $siakadStudent = Cache::remember("profile.siakad.{$nim}", 300, function () use ($siakadService, $nim) {
                $results = $siakadService->searchStudents($nim, 5);

                return collect($results)->firstWhere('nim', $nim);
            });
        }

        // Registrasi aplikasi di SSO (nama aplikasi, role dan permission yang
        // didefinisikan untuk aplikasi ini) hanya relevan bagi super admin
        // dan hanya diambil bila sesi login membawa token SSO.
        $ssoAppAccess = null;
        $ssoToken = $request->session()->get('sso_token');
        if ($isSuperAdmin && $ssoToken) {
            $ssoAppAccess = Cache::remember('profile.sso_app_access', 300, function () use ($ssoService, $ssoToken) {
                return $ssoService->getAppAccess($ssoToken);
            });
        }

        return view('profile.index', [
            'user' => $user,
            'availableRoles' => $availableRoles,
            'roleLabels' => $roleLabels,
            'isSuperAdmin' => $isSuperAdmin,
            'isOrgAdmin' => $isOrgAdmin,
            'isStudent' => $isStudent,
            'manageableOrganizations' => $manageableOrganizations,
            'selectedOrganization' => $selectedOrganization,
            'siakadStudent' => $siakadStudent,
            'ssoRoles' => $request->session()->get('sso_roles', []),
            'ssoPermissions' => $request->session()->get('sso_permissions', []),
            'ssoMappedRoles' => $ssoMappedRoles,
            'ssoMeProfile' => $request->session()->get('sso_me_profile'),
            'ssoAppAccess' => $ssoAppAccess,
        ]);
    }

    /**
     * Tetapkan organisasi aktif untuk area admin organisasi.
     *
     * Super admin boleh memilih organisasi aktif mana pun; admin organisasi
     * hanya boleh memilih organisasi yang ditugaskan kepadanya, kecuali hak
     * admin organisasinya berasal dari role SSO tanpa penugasan lokal.
     */
    public function selectOrganization(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'organization_id' => ['required', 'integer', 'exists:organizations,id'],
        ]);

        $availableRoles = $request->session()->get('available_roles', []);
        if ($availableRoles === [] && $request->session()->get('user_role')) {
            $availableRoles = [$request->session()->get('user_role')];
        }

        $organizationId = (int) $validated['organization_id'];
        $isSuperAdmin = in_array('super_admin', $availableRoles, true);

        if (! $isSuperAdmin) {
            $assigned = OrganizationAdmin::where('sso_email', $request->session()->get('user_email'))
                ->where('is_active', true)
                ->where('organization_id', $organizationId)
                ->exists();

            $hasLocalAssignment = OrganizationAdmin::where('sso_email', $request->session()->get('user_email'))
                ->where('is_active', true)
                ->exists();
            $isOrgAdminFromSso = in_array('org_admin', $request->session()->get('sso_mapped_roles', []), true);

            if (! $assigned && ! ($isOrgAdminFromSso && ! $hasLocalAssignment)) {
                abort(403, 'Anda tidak memiliki akses ke organisasi ini.');
            }
        }

        $request->session()->put('admin_organization_id', $organizationId);

        $organization = Organization::findOrFail($organizationId);

        return redirect()->route('profile.index')
            ->with('success', "Organisasi aktif diganti ke {$organization->name}.");
    }
}

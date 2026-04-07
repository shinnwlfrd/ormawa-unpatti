<?php

namespace App\Http\Controllers\SSO;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\OrganizationAdmin;
use App\Models\User;
use App\Models\ActivityLog;
use App\Services\SSOService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

class AuthController extends Controller
{
    protected SSOService $ssoService;

    public function __construct(SSOService $ssoService)
    {
        $this->ssoService = $ssoService;
    }

    /**
     * Redirect to SSO authorization page.
     */
    public function redirect(Request $request)
    {
        $authData = $this->ssoService->getAuthorizationUrl();

        $request->session()->put('state', $authData['state']);

        return redirect($authData['url']);
    }

    /**
     * Handle SSO callback — exchange code for token, get user info, determine role.
     */
    public function callback(Request $request)
    {
        // Clear state from session if it exists (stateless callback)
        $request->session()->forget('state');

        // Handle SSO error from provider
        if ($request->has('error')) {
            Log::error('SSO Login Error from Provider', [
                'error' => $request->error,
                'description' => $request->error_description
            ]);
            return redirect()->route('home')->with('error', 'Login SSO gagal: ' . ($request->error_description ?? $request->error));
        }

        // Ensure authorization code is present
        if (!$request->has('code')) {
            return redirect()->route('home')->with('error', 'Tidak ada kode otorisasi dari SSO.');
        }

        try {
            // Exchange code for tokens
            $tokenData = $this->ssoService->exchangeCodeForTokens($request->code);

            if (!$tokenData || !isset($tokenData['access_token'])) {
                return redirect()->route('home')->with('error', 'Gagal mendapatkan access token dari SSO.');
            }

            $accessToken = $tokenData['access_token'];

            // Get user info from SSO
            $userInfo = $this->ssoService->getUserInfo($accessToken);

            if (!$userInfo) {
                return redirect()->route('home')->with('error', 'Gagal mendapatkan data user dari SSO.');
            }

            // Extract email — ensure it's a valid UNPATTI SSO account
            $email = $userInfo['email'] ?? null;

            if (!$email || !$this->isUnpattiEmail($email)) {
                return redirect()->route('home')->with('error', 'Hanya akun SSO UNPATTI yang dapat login.');
            }

            // Create or update user in database (shadow user, data master tetap di SSO / Siakad)
            $ssoId = (string) ($userInfo['user_id'] ?? $userInfo['id'] ?? $userInfo['sub'] ?? $email);
            $userData = [
                'email' => $email,
                'name' => $userInfo['name'] ?? $userInfo['full_name'] ?? 'User',
                'nim' => $userInfo['nim'] ?? $userInfo['username'] ?? null,
                'photo_url' => $userInfo['photo'] ?? $userInfo['avatar'] ?? null,
                'raw_data' => $userInfo,
            ];

            // Try to find existing user by sso_id first, then by email
            $user = User::where('sso_id', $ssoId)->first()
                ?? User::where('email', $email)->first();

            if ($user) {
                $user->update(array_merge($userData, ['sso_id' => $ssoId]));
            } else {
                $user = User::create(array_merge($userData, ['sso_id' => $ssoId]));
            }
            // Determine all roles for this account (super_admin / org_admin / student)
            $roles = $this->determineRoles($user->email);

            // Store base session data (tanpa menetapkan role aktif dulu)
            $request->session()->put([
                'sso_user' => $userInfo,
                'sso_token' => $accessToken,
                'sso_authenticated' => true,
                'user_email' => $user->email,
                'user_id' => $user->id,
                'user_name' => $user->name,
                'available_roles' => $roles,
            ]);

            // Jika hanya punya satu role, langsung aktifkan dan redirect
            if (count($roles) === 1) {
                $role = $roles[0];

                $request->session()->put('user_role', $role);

                ActivityLog::log('login', "User {$user->name} logged in via SSO as {$role}", null);

                // Untuk org_admin, cek apakah punya lebih dari satu organisasi
                if ($role === 'org_admin') {
                    return $this->handleOrgAdminRedirect($user->email);
                }

                return match ($role) {
                    'super_admin' => redirect()->route('superadmin.dashboard'),
                    default => redirect()->route('student.organizations.index'),
                };
            }

            // Jika punya lebih dari satu role, arahkan ke halaman pemilih role
            ActivityLog::log('login', "User {$user->name} logged in via SSO with multiple roles", null);

            return redirect()->route('sso.choose-role.show');
        } catch (\Exception $e) {
            Log::error('SSO Callback Error', ['error' => $e->getMessage()]);
            return redirect()->route('home')->with('error', 'Terjadi kesalahan saat autentikasi.');
        }
    }

    /**
     * Logout — invalidate SSO and local session.
     */
    public function logout(Request $request)
    {
        $accessToken = $request->session()->get('sso_token');

        if ($accessToken) {
            try {
                $this->ssoService->logout($accessToken);
            } catch (\Exception $e) {
                Log::error('SSO Logout Error', ['error' => $e->getMessage()]);
            }
        }

        ActivityLog::log('logout', 'User ' . session('user_name', 'Unknown') . ' logged out');

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(config('portal.url'));
    }

    /**
     * Halaman untuk memilih role ketika akun punya lebih dari satu role.
     */
    public function chooseRole(Request $request)
    {
        if (!$request->session()->get('sso_authenticated')) {
            return redirect()->route('home');
        }

        $roles = $request->session()->get('available_roles', []);

        // Jika tidak ada atau hanya satu role, langsung arahkan ke dashboard
        if (count($roles) <= 1) {
            $email = $request->session()->get('user_email');
            $role = $roles[0] ?? $this->determineRoles($email)[0] ?? 'student';

            $request->session()->put('user_role', $role);

            if ($role === 'org_admin') {
                return $this->handleOrgAdminRedirect($email);
            }

            return match ($role) {
                'super_admin' => redirect()->route('superadmin.dashboard'),
                default => redirect()->route('student.organizations.index'),
            };
        }

        $roleLabels = [
            'super_admin' => 'Super Admin',
            'org_admin' => 'Admin Organisasi',
            'student' => 'Mahasiswa',
        ];

        return view('auth.choose-role', [
            'availableRoles' => $roles,
            'roleLabels' => $roleLabels,
        ]);
    }

    /**
     * Simpan role yang dipilih user dan redirect ke dashboard.
     */
    public function storeRole(Request $request)
    {
        if (!$request->session()->get('sso_authenticated')) {
            return redirect()->route('home');
        }

        $available = $request->session()->get('available_roles', []);

        if (empty($available)) {
            return redirect()->route('home');
        }

        $request->validate([
            'role' => ['required', 'string'],
        ]);

        $selected = $request->input('role');

        // Pastikan role yang dipilih memang dimiliki user
        if (!in_array($selected, $available, true)) {
            abort(403, 'Role tidak valid untuk akun ini.');
        }

        $request->session()->put('user_role', $selected);

        $userName = $request->session()->get('user_name', 'Unknown');
        ActivityLog::log('select_role', "User {$userName} selected role {$selected}", null);

        // Untuk org_admin, cek apakah punya lebih dari satu organisasi
        if ($selected === 'org_admin') {
            $email = $request->session()->get('user_email');
            return $this->handleOrgAdminRedirect($email);
        }

        return match ($selected) {
            'super_admin' => redirect()->route('superadmin.dashboard'),
            default => redirect()->route('student.organizations.index'),
        };
    }

    /**
     * Determine all roles for a given email.
     * Priority is applied later when memilih role tunggal.
     */
    protected function determineRoles(string $email): array
    {
        $roles = [];

        if (in_array($email, config('superadmin.emails', []))) {
            $roles[] = 'super_admin';
        }

        $isOrgAdmin = OrganizationAdmin::where('sso_email', $email)
            ->where('is_active', true)
            ->exists();

        if ($isOrgAdmin) {
            $roles[] = 'org_admin';
        }

        if (str_contains($email, '@student.unpatti.ac.id')) {
            $roles[] = 'student';
        }

        // Jika tidak memenuhi kriteria apapun, fallback sebagai student
        if (empty($roles)) {
            $roles[] = 'student';
        }

        return $roles;
    }

    /**
     * Handle redirect for org_admin: jika punya 1 organisasi langsung masuk,
     * jika punya 2+ organisasi arahkan ke halaman pemilih organisasi.
     */
    protected function handleOrgAdminRedirect(string $email)
    {
        $adminOrgs = OrganizationAdmin::where('sso_email', $email)
            ->where('is_active', true)
            ->get();

        if ($adminOrgs->count() === 1) {
            // Hanya 1 organisasi, langsung masuk
            session(['admin_organization_id' => $adminOrgs->first()->organization_id]);
            return redirect()->route('admin.dashboard');
        }

        if ($adminOrgs->count() > 1) {
            // Lebih dari 1 organisasi, simpan daftar org_ids ke session lalu arahkan ke pemilih
            session(['admin_org_ids' => $adminOrgs->pluck('organization_id')->toArray()]);
            return redirect()->route('sso.choose-organization.show');
        }

        // Tidak punya organisasi sama sekali (seharusnya tidak terjadi)
        return redirect()->route('home')->with('error', 'Akun Anda belum ditugaskan ke organisasi manapun.');
    }

    /**
     * Halaman pemilih organisasi untuk admin yang mengelola lebih dari 1 organisasi.
     */
    public function chooseOrganization(Request $request)
    {
        if (!$request->session()->get('sso_authenticated') || $request->session()->get('user_role') !== 'org_admin') {
            return redirect()->route('home');
        }

        $orgIds = $request->session()->get('admin_org_ids', []);

        if (empty($orgIds)) {
            return redirect()->route('admin.dashboard');
        }

        $organizations = Organization::whereIn('id', $orgIds)->get();

        return view('auth.choose-organization', [
            'organizations' => $organizations,
        ]);
    }

    /**
     * Simpan organisasi yang dipilih admin dan redirect ke dashboard.
     */
    public function storeOrganization(Request $request)
    {
        if (!$request->session()->get('sso_authenticated') || $request->session()->get('user_role') !== 'org_admin') {
            return redirect()->route('home');
        }

        $request->validate([
            'organization_id' => ['required', 'string'],
        ]);

        $orgId = $request->input('organization_id');
        $allowedIds = $request->session()->get('admin_org_ids', []);

        // Pastikan organisasi yang dipilih memang ada dalam daftar yang dikelola
        if (!in_array($orgId, $allowedIds)) {
            abort(403, 'Anda tidak memiliki akses ke organisasi ini.');
        }

        session(['admin_organization_id' => $orgId]);

        $org = Organization::find($orgId);
        $userName = $request->session()->get('user_name', 'Unknown');
        ActivityLog::log('select_organization', "User {$userName} memilih organisasi: {$org->name}", $orgId);

        return redirect()->route('admin.dashboard');
    }

    /**
     * Validate that the email belongs to UNPATTI SSO domain.
     */
    protected function isUnpattiEmail(string $email): bool
    {
        return str_ends_with($email, '.unpatti.ac.id') || str_ends_with($email, '@unpatti.ac.id');
    }
}

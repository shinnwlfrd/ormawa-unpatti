<?php

namespace App\Http\Controllers\SSO;

use App\Http\Controllers\Controller;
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
        $request->session()->put('state', $state = Str::random(40));

        return redirect($this->ssoService->getAuthorizationUrl($state));
    }

    /**
     * Handle SSO callback — exchange code for token, get user info, determine role.
     */
    public function callback(Request $request)
    {
        // Validate state for CSRF protection
        $state = $request->session()->pull('state');

        throw_unless(
            strlen($state) > 0 && $state === $request->state,
            InvalidArgumentException::class,
            'Invalid state value.'
        );

        try {
            // Exchange code for token
            $tokenData = $this->ssoService->getAccessToken($request->code);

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

                // Set org admin context if applicable
                $orgId = null;
                if ($role === 'org_admin') {
                    $adminOrg = OrganizationAdmin::where('sso_email', $user->email)
                        ->where('is_active', true)
                        ->first();

                    if ($adminOrg) {
                        session(['admin_organization_id' => $adminOrg->organization_id]);
                        $orgId = $adminOrg->organization_id;
                    }
                }

                ActivityLog::log('login', "User {$user->name} logged in via SSO as {$role}", $orgId);

                // Redirect based on role
                return match ($role) {
                    'super_admin' => redirect()->route('superadmin.dashboard'),
                    'org_admin' => redirect()->route('admin.dashboard'),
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

        return redirect()->route('home');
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

            // Set org admin context if applicable
            if ($role === 'org_admin') {
                $adminOrg = OrganizationAdmin::where('sso_email', $email)
                    ->where('is_active', true)
                    ->first();
                if ($adminOrg) {
                    session(['admin_organization_id' => $adminOrg->organization_id]);
                }
            }

            return match ($role) {
                'super_admin' => redirect()->route('superadmin.dashboard'),
                'org_admin' => redirect()->route('admin.dashboard'),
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

        // Set org admin context if applicable
        if ($selected === 'org_admin') {
            $email = $request->session()->get('user_email');
            $adminOrg = OrganizationAdmin::where('sso_email', $email)
                ->where('is_active', true)
                ->first();
            if ($adminOrg) {
                session(['admin_organization_id' => $adminOrg->organization_id]);
            }
        }

        $userName = $request->session()->get('user_name', 'Unknown');
        ActivityLog::log('select_role', "User {$userName} selected role {$selected}", null);

        return match ($selected) {
            'super_admin' => redirect()->route('superadmin.dashboard'),
            'org_admin' => redirect()->route('admin.dashboard'),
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
     * Validate that the email belongs to UNPATTI SSO domain.
     */
    protected function isUnpattiEmail(string $email): bool
    {
        return str_ends_with($email, '.unpatti.ac.id') || str_ends_with($email, '@unpatti.ac.id');
    }
}

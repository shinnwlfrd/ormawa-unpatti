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

            // Create or update user in database
            $user = User::updateOrCreate(
                ['sso_id' => (string) ($userInfo['id'] ?? $userInfo['sub'] ?? $email)],
                [
                    'email' => $email,
                    'name' => $userInfo['name'] ?? $userInfo['full_name'] ?? 'User',
                    'nim' => $userInfo['nim'] ?? $userInfo['username'] ?? null,
                    'photo_url' => $userInfo['photo'] ?? $userInfo['avatar'] ?? null,
                    'raw_data' => $userInfo,
                ]
            );

            // Determine user role
            $role = $this->determineRole($user->email);

            // Store session data
            $request->session()->put([
                'sso_user' => $userInfo,
                'sso_token' => $accessToken,
                'sso_authenticated' => true,
                'user_role' => $role,
                'user_email' => $user->email,
                'user_id' => $user->id,
                'user_name' => $user->name,
            ]);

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
     * Determine user role based on email.
     * Priority: super_admin > org_admin > student
     */
    protected function determineRole(string $email): string
    {
        // 1. Check super admin (hardcoded in config, not .env)
        if (in_array($email, config('superadmin.emails', []))) {
            return 'super_admin';
        }

        // 2. Check org admin (assigned by superadmin)
        $isOrgAdmin = OrganizationAdmin::where('sso_email', $email)
            ->where('is_active', true)
            ->exists();

        if ($isOrgAdmin) {
            return 'org_admin';
        }

        // 3. Default: student
        return 'student';
    }

    /**
     * Validate that the email belongs to UNPATTI SSO domain.
     */
    protected function isUnpattiEmail(string $email): bool
    {
        return str_ends_with($email, '.unpatti.ac.id') || str_ends_with($email, '@unpatti.ac.id');
    }
}

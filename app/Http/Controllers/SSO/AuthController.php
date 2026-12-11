<?php

namespace App\Http\Controllers\SSO;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Organization;
use App\Models\OrganizationAdmin;
use App\Models\User;
use App\Services\SSOService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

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
                'description' => $request->error_description,
            ]);

            return redirect()->route('home')->with('error', 'Login SSO gagal: '.($request->error_description ?? $request->error));
        }

        // Ensure authorization code is present
        if (! $request->has('code')) {
            return redirect()->route('home')->with('error', 'Tidak ada kode otorisasi dari SSO.');
        }

        try {
            // Exchange code for tokens
            $tokenData = $this->ssoService->exchangeCodeForTokens($request->code);

            if (! $tokenData || ! isset($tokenData['access_token'])) {
                return redirect()->route('home')->with('error', 'Gagal mendapatkan access token dari SSO.');
            }

            $accessToken = $tokenData['access_token'];

            // Get user info from SSO
            $userInfo = $this->ssoService->getUserInfo($accessToken);

            if (! $userInfo) {
                return redirect()->route('home')->with('error', 'Gagal mendapatkan data user dari SSO.');
            }

            // Endpoint userinfo provider (/api/me) mengirim identitas LDAP
            // dan role sumber akun (misalnya `mahasiswa`) yang tidak ada pada
            // payload per aplikasi (/api/me/roles). Gabungkan keduanya, dengan
            // payload per aplikasi sebagai prioritas untuk field yang sama.
            $meProfile = $this->ssoService->getMeProfile($accessToken);

            if ($meProfile) {
                $userInfo = array_merge($meProfile, $userInfo);

                if (empty($userInfo['user_id']) && ! empty($meProfile['uuid'])) {
                    $userInfo['user_id'] = $meProfile['uuid'];
                }

                $userInfo['me_profile'] = $meProfile;
            }

            // Extract email — ensure it's a valid UNPATTI SSO account
            $email = $userInfo['email'] ?? null;

            if (! $email || ! $this->isUnpattiEmail($email)) {
                return redirect()->route('home')->with('error', 'Hanya akun SSO UNPATTI yang dapat login.');
            }

            // Create or update user in database (shadow user, data master tetap di SSO / Siakad)
            $ssoId = (string) ($userInfo['user_id'] ?? $userInfo['id'] ?? $userInfo['sub'] ?? $email);
            $userData = [
                'email' => $email,
                'name' => $userInfo['name'] ?? $userInfo['full_name'] ?? 'User',
                'nim' => $userInfo['nim'] ?? $userInfo['username']
                    ?? (str_contains($email, '@student.unpatti.ac.id') ? explode('@', $email)[0] : null),
                'mobile' => $userInfo['mobile'] ?? null,
                'photo_url' => $userInfo['photo'] ?? $userInfo['avatar'] ?? null,
                'raw_data' => $userInfo,
            ];

            // Try to find existing user by sso_id first, then by email
            $user = User::where('sso_id', $ssoId)->first()
                ?? User::where('email', $email)->first();

            if ($user) {
                // SSO tidak selalu mengirim mobile/photo; jangan timpa yang
                // sudah tersimpan dengan null bila payload tidak memuatnya.
                $user->update(array_merge($userData, [
                    'sso_id' => $ssoId,
                    'mobile' => $userInfo['mobile'] ?? $user->mobile,
                    'photo_url' => $userInfo['photo'] ?? $userInfo['avatar'] ?? $user->photo_url,
                ]));
            } else {
                $user = User::create(array_merge($userData, ['sso_id' => $ssoId]));
            }
            // Determine all roles for this account (super_admin / org_admin / student).
            // Akun boleh memiliki beberapa role sekaligus; tidak ada halaman
            // pemilih role saat login. Role utama hanya penentu tujuan awal
            // dan label sesi, sedangkan available_roles yang dipakai CheckRole.
            //
            // Payload /api/me/roles juga mengirim roles dan permissions yang
            // didefinisikan di SSO untuk aplikasi ini. Keduanya dinormalisasi
            // dan dipetakan ke role lokal, lalu digabung dengan penentuan
            // lokal (config superadmin, penugasan admin organisasi, domain
            // email mahasiswa) sebagai fallback selama role SSO belum dibuat
            // atau belum ditugaskan untuk aplikasi ini.
            $ssoRoleNames = $this->normalizeSsoNames($userInfo['roles'] ?? []);
            $ssoPermissionNames = $this->normalizeSsoNames($userInfo['permissions'] ?? []);
            $meRoleNames = $this->normalizeSsoNames(array_merge(
                [$meProfile['role'] ?? null],
                $meProfile['type']['role'] ?? []
            ));
            $ssoMappedRoles = $this->mapSsoNamesToLocalRoles(array_merge($ssoRoleNames, $ssoPermissionNames, $meRoleNames));

            $roles = $this->determineRoles($user->email, $ssoMappedRoles);
            $primaryRole = $roles[0] ?? 'student';

            $adminOrganizationId = null;
            if (in_array('org_admin', $roles, true)) {
                $adminOrganizationId = OrganizationAdmin::where('sso_email', $user->email)
                    ->where('is_active', true)
                    ->orderBy('organization_id')
                    ->value('organization_id');

                // Admin organisasi dari role SSO belum tentu punya penugasan
                // organisasi lokal; beri konteks awal organisasi aktif pertama
                // yang dapat diganti kapan saja di halaman profil.
                if (! $adminOrganizationId && in_array('org_admin', $ssoMappedRoles, true)) {
                    $adminOrganizationId = Organization::where('is_active', true)
                        ->orderBy('name')
                        ->value('id');
                }
            }

            $request->session()->put([
                'sso_user' => $userInfo,
                'sso_token' => $accessToken,
                'sso_authenticated' => true,
                'user_email' => $user->email,
                'user_id' => $user->id,
                'user_name' => $user->name,
                'available_roles' => $roles,
                'user_role' => $primaryRole,
                'admin_organization_id' => $adminOrganizationId,
                'sso_roles' => $ssoRoleNames,
                'sso_permissions' => $ssoPermissionNames,
                'sso_mapped_roles' => $ssoMappedRoles,
                'sso_me_profile' => $meProfile,
                'sso_me_roles' => $meRoleNames,
            ]);

            ActivityLog::log('login', "User {$user->name} logged in via SSO as {$primaryRole}", null);

            return match ($primaryRole) {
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
     * Logout from this application and return to the portal.
     */
    public function logout(Request $request)
    {
        ActivityLog::log('logout', 'User '.session('user_name', 'Unknown').' logged out');

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(config('portal.url'));
    }

    /**
     * Determine all roles for a given email.
     * Urutan hasil menentukan role utama (tujuan awal setelah login);
     * semua role di daftar ini tetap berlaku pada CheckRole.
     *
     * @param  list<string>  $ssoMappedRoles  Role lokal hasil pemetaan payload SSO.
     * @return list<string>
     */
    protected function determineRoles(string $email, array $ssoMappedRoles = []): array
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

        $roles = array_merge($roles, $ssoMappedRoles);

        // Jika tidak memenuhi kriteria apapun, fallback sebagai student
        if ($roles === []) {
            $roles[] = 'student';
        }

        return $this->orderLocalRoles($roles);
    }

    /**
     * Normalisasi entries roles/permissions dari SSO yang dapat berbentuk
     * string tunggal atau objek `{id, name}`.
     *
     * @return list<string>
     */
    protected function normalizeSsoNames(mixed $entries): array
    {
        if (! is_array($entries)) {
            return [];
        }

        $names = [];

        foreach ($entries as $entry) {
            $name = is_array($entry)
                ? ($entry['name'] ?? $entry['role'] ?? null)
                : (is_string($entry) ? $entry : null);

            if (is_string($name) && trim($name) !== '') {
                $names[] = strtolower(str_replace(['-', ' '], '_', trim($name)));
            }
        }

        return array_values(array_unique($names));
    }

    /**
     * Petakan nama role/permission SSO ke role lokal aplikasi ini.
     *
     * Permission SSO berbentuk nama bertitik per aplikasi, misalnya
     * `super_admin.dashboard.read` atau `admin_organisasi.members.read`.
     * Nama `admin` polos sengaja tidak dipetakan: di SSO nama itu dapat
     * berarti admin aplikasi lain, bukan konteks admin organisasi di sini.
     *
     * @param  list<string>  $names
     * @return list<string>
     */
    protected function mapSsoNamesToLocalRoles(array $names): array
    {
        $mapped = [];

        foreach ($names as $name) {
            if (str_contains($name, 'super')) {
                $mapped[] = 'super_admin';
            } elseif (str_contains($name, 'mahasiswa') || str_contains($name, 'student')) {
                $mapped[] = 'student';
            } elseif (str_contains($name, 'admin')
                && (str_contains($name, 'organisasi') || str_contains($name, 'org'))) {
                $mapped[] = 'org_admin';
            }
        }

        return $this->orderLocalRoles($mapped);
    }

    /**
     * Urutkan role lokal menurut prioritas tujuan awal setelah login.
     *
     * @param  list<string>  $roles
     * @return list<string>
     */
    protected function orderLocalRoles(array $roles): array
    {
        return array_values(array_filter(
            ['super_admin', 'org_admin', 'student'],
            fn (string $role): bool => in_array($role, $roles, true)
        ));
    }

    /**
     * Validate that the email belongs to UNPATTI SSO domain.
     */
    protected function isUnpattiEmail(string $email): bool
    {
        return str_ends_with($email, '.unpatti.ac.id') || str_ends_with($email, '@unpatti.ac.id');
    }
}

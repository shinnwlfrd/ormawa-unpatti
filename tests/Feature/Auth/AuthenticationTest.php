<?php

namespace Tests\Feature\Auth;

use App\Models\Organization;
use App\Models\OrganizationAdmin;
use App\Services\SSOService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Mockery;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_redirects_to_the_sso_authorization_page(): void
    {
        config([
            'sso.siakad.base_url' => 'https://sso.example.test',
            'sso.siakad.client_id' => 'test-client',
            'sso.siakad.redirect_uri' => 'https://app.example.test/sso/callback',
            'sso.siakad.scopes' => 'openid,profile,email',
        ]);

        $response = $this->get(route('sso.login'))->assertRedirect();

        $this->assertStringContainsString(
            'https://sso.example.test/oauth/authorize',
            (string) $response->headers->get('Location')
        );
        $this->assertStringContainsString(
            'client_id=test-client',
            (string) $response->headers->get('Location')
        );
    }

    public function test_sso_callback_without_code_redirects_home_with_an_error(): void
    {
        $this->get(route('sso.callback'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('error');
    }

    public function test_multi_role_users_are_not_asked_to_choose_a_role_at_login(): void
    {
        $email = '202351041@student.unpatti.ac.id';
        config(['superadmin.emails' => [$email]]);

        $organization = Organization::create([
            'name' => 'BEM Fakultas Teknik',
            'category' => 'BEM',
            'faculty' => 'Fakultas Teknik',
            'is_active' => true,
        ]);

        OrganizationAdmin::create([
            'organization_id' => $organization->id,
            'sso_email' => $email,
            'sso_name' => 'Glori Warahuwena',
            'is_active' => true,
        ]);

        $this->bindFakeSsoService($email, ['mobile' => '081234567890'], null);

        $this->get(route('sso.callback', ['code' => 'test-code']))
            ->assertRedirect(route('superadmin.dashboard'))
            ->assertSessionHas('available_roles', ['super_admin', 'org_admin', 'student'])
            ->assertSessionHas('user_role', 'super_admin')
            ->assertSessionHas('admin_organization_id', $organization->id);

        $this->assertFalse(Route::has('sso.choose-role.show'));
        $this->assertFalse(Route::has('sso.choose-role.store'));
        $this->assertFalse(Route::has('sso.choose-organization.show'));
        $this->assertDatabaseHas('users', [
            'email' => $email,
            'nim' => '202351041',
            'mobile' => '081234567890',
        ]);
    }

    public function test_sso_admin_organisasi_role_grants_org_admin_without_a_local_assignment(): void
    {
        config(['superadmin.emails' => []]);
        $email = 'petugas@staff.unpatti.ac.id';

        Organization::create([
            'name' => 'HIMA Teknik Informatika',
            'category' => 'HIMA',
            'faculty' => 'Fakultas Teknik',
            'is_active' => true,
        ]);
        $firstOrganization = Organization::create([
            'name' => 'BEM Fakultas Teknik',
            'category' => 'BEM',
            'faculty' => 'Fakultas Teknik',
            'is_active' => true,
        ]);

        $this->bindFakeSsoService($email, [
            'name' => 'Petugas Uji',
            'roles' => [['id' => 7, 'name' => 'admin-organisasi']],
            'permissions' => ['admin_organisasi.members.read'],
        ]);

        $this->get(route('sso.callback', ['code' => 'test-code']))
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('available_roles', ['org_admin'])
            ->assertSessionHas('sso_roles', ['admin_organisasi'])
            ->assertSessionHas('sso_permissions', ['admin_organisasi.members.read'])
            ->assertSessionHas('sso_mapped_roles', ['org_admin'])
            ->assertSessionHas('admin_organization_id', $firstOrganization->id);
    }

    public function test_sso_super_admin_role_grants_super_admin_even_without_local_config(): void
    {
        config(['superadmin.emails' => []]);
        $email = 'petugas@staff.unpatti.ac.id';

        $this->bindFakeSsoService($email, [
            'name' => 'Petugas Uji',
            'roles' => ['super-admin'],
        ]);

        $this->get(route('sso.callback', ['code' => 'test-code']))
            ->assertRedirect(route('superadmin.dashboard'))
            ->assertSessionHas('available_roles', ['super_admin'])
            ->assertSessionHas('sso_mapped_roles', ['super_admin']);
    }

    public function test_me_profile_source_role_and_uuid_are_used(): void
    {
        config(['superadmin.emails' => []]);
        $email = 'petugas@staff.unpatti.ac.id';

        $this->bindFakeSsoService($email, [
            'name' => 'Petugas Uji',
            'user_id' => null,
        ], [
            'uuid' => 'uuid-dari-me',
            'email' => $email,
            'name' => 'Petugas Uji',
            'mobile' => '081200001111',
            'ldapUnit' => 'cn=Petugas Uji,ou=mhs_users,dc=unpatti,dc=ac,dc=id',
            'role' => 'mahasiswa',
            'type' => ['role' => ['mahasiswa']],
        ]);

        $this->get(route('sso.callback', ['code' => 'test-code']))
            ->assertRedirect(route('student.organizations.index'))
            ->assertSessionHas('available_roles', ['student'])
            ->assertSessionHas('sso_me_roles', ['mahasiswa'])
            ->assertSessionHas('sso_me_profile.role', 'mahasiswa');

        $this->assertDatabaseHas('users', [
            'email' => $email,
            'sso_id' => 'uuid-dari-me',
            'mobile' => '081200001111',
        ]);
    }

    public function test_navigation_menu_can_be_rendered_for_a_student(): void
    {
        $this->withSession([
            'sso_authenticated' => true,
            'available_roles' => ['student'],
            'user_role' => 'student',
            'user_id' => 123,
            'user_name' => 'Mahasiswa Uji',
            'user_email' => 'mahasiswa@student.unpatti.ac.id',
        ])->get(route('student.organizations.index'))
            ->assertOk()
            ->assertSee('Organisasi Saya')
            ->assertSee('Profil')
            ->assertSee(route('profile.index'), false);
    }

    public function test_users_can_logout(): void
    {
        config(['portal.url' => 'https://portal.example.test/portal']);

        $this->withSession([
            'sso_authenticated' => true,
            'sso_token' => 'example-token',
            'user_name' => 'Mahasiswa Uji',
        ])->post(route('sso.logout'))
            ->assertRedirect('https://portal.example.test/portal')
            ->assertSessionMissing('sso_authenticated');
    }

    private function bindFakeSsoService(string $email, array $userInfoOverrides = [], ?array $meProfile = null): void
    {
        $ssoService = Mockery::mock(SSOService::class);
        $ssoService->shouldReceive('exchangeCodeForTokens')
            ->once()
            ->with('test-code')
            ->andReturn(['access_token' => 'test-token']);
        $ssoService->shouldReceive('getMeProfile')
            ->once()
            ->with('test-token')
            ->andReturn($meProfile);
        $ssoService->shouldReceive('getUserInfo')
            ->once()
            ->with('test-token')
            ->andReturn(array_merge([
                'user_id' => 'sso-test-1',
                'email' => $email,
                'name' => 'Glori Warahuwena',
            ], $userInfoOverrides));

        $this->app->instance(SSOService::class, $ssoService);
    }
}

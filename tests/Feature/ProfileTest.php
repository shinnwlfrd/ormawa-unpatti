<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\OrganizationAdmin;
use App\Models\User;
use App\Services\SiakadService;
use App\Services\SSOService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Mockery;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Profil membaca data SIAKAD untuk fakultas/prodi; tes memakai mode
        // mock lokal agar tidak memanggil API SIAKAD asli.
        config(['siakad.use_mock' => true]);
    }

    public function test_profile_page_is_displayed_for_an_sso_user(): void
    {
        $user = User::factory()->create();

        $response = $this->ssoSession($user, ['student'])
            ->get(route('profile.index'))
            ->assertOk()
            ->assertSee('Informasi Akun')
            ->assertSee('/images/avatar-character.svg')
            ->assertSee($user->name)
            ->assertSee($user->email)
            ->assertSee('Mahasiswa');

        $this->assertSame(2, substr_count($response->getContent(), 'src="'.asset('images/avatar-character.svg').'"'));
    }

    public function test_profile_keeps_the_sso_photo_when_available(): void
    {
        $user = User::factory()->create(['photo_url' => 'https://example.test/photo.jpg']);

        $this->ssoSession($user, ['student'])
            ->get(route('profile.index'))
            ->assertOk()
            ->assertSee('https://example.test/photo.jpg')
            ->assertSee('data-fallback="'.asset('images/avatar-character.svg').'"', false);
    }

    public function test_super_admin_profile_shows_navigation_to_all_areas(): void
    {
        $user = User::factory()->create();

        $this->ssoSession($user, ['super_admin'])
            ->get(route('profile.index'))
            ->assertOk()
            ->assertSee(route('superadmin.dashboard'), false)
            ->assertSee(route('admin.dashboard'), false)
            ->assertSee(route('student.organizations.index'), false);
    }

    public function test_super_admin_can_access_student_and_admin_areas_without_choosing_a_role(): void
    {
        $user = User::factory()->create();
        $organization = $this->organization('BEM Fakultas Teknik');

        $this->ssoSession($user, ['super_admin'], $organization->id)
            ->get(route('student.organizations.index'))
            ->assertOk();

        $this->ssoSession($user, ['super_admin'], $organization->id)
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_super_admin_can_select_any_organization_on_the_profile_page(): void
    {
        $user = User::factory()->create();
        $this->organization('BEM Fakultas Teknik');
        $secondOrganization = $this->organization('HIMA Teknik Informatika');

        $this->ssoSession($user, ['super_admin'])
            ->post(route('profile.organization.store'), [
                'organization_id' => $secondOrganization->id,
            ])
            ->assertRedirect(route('profile.index'))
            ->assertSessionHas('admin_organization_id', $secondOrganization->id);
    }

    public function test_org_admin_can_only_select_an_assigned_organization(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@student.unpatti.ac.id',
        ]);
        $assigned = $this->organization('BEM Fakultas Teknik');
        $unassigned = $this->organization('HIMA Teknik Informatika');

        OrganizationAdmin::create([
            'organization_id' => $assigned->id,
            'sso_email' => $user->email,
            'sso_name' => $user->name,
            'is_active' => true,
        ]);

        $this->ssoSession($user, ['org_admin'], $assigned->id)
            ->post(route('profile.organization.store'), [
                'organization_id' => $unassigned->id,
            ])
            ->assertForbidden();
    }

    public function test_admin_area_without_an_active_organization_redirects_to_the_profile_page(): void
    {
        $user = User::factory()->create();

        $this->ssoSession($user, ['org_admin'])
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('profile.index'))
            ->assertSessionHas('error');
    }

    public function test_student_cannot_select_an_organization(): void
    {
        $user = User::factory()->create();
        $organization = $this->organization('BEM Fakultas Teknik');

        $this->ssoSession($user, ['student'])
            ->post(route('profile.organization.store'), [
                'organization_id' => $organization->id,
            ])
            ->assertForbidden();
    }

    public function test_profile_shows_mobile_and_sso_roles_and_permissions(): void
    {
        $user = User::factory()->create();

        $this->ssoSession($user, ['student'], null, [
            'sso_roles' => ['mahasiswa'],
            'sso_permissions' => ['mahasiswa.dashboard.read'],
            'sso_mapped_roles' => ['student'],
            'sso_me_profile' => [
                'role' => 'mahasiswa',
                'ldapUnit' => 'cn=Glori Warahuwena,ou=mhs_users,dc=unpatti,dc=ac,dc=id',
            ],
        ])->get(route('profile.index'))
            ->assertOk()
            ->assertSee($user->mobile)
            ->assertSee('mahasiswa')
            ->assertSee('mahasiswa.dashboard.read')
            ->assertSee('Role sumber')
            ->assertSee('ou=mhs_users');
    }

    public function test_profile_enriches_student_data_from_siakad(): void
    {
        $user = User::factory()->create();

        $siakadService = Mockery::mock(SiakadService::class);
        $siakadService->shouldReceive('searchStudents')
            ->once()
            ->with($user->nim, 5)
            ->andReturn([[
                'nim' => $user->nim,
                'name' => $user->name,
                'fakultas' => 'Fakultas Teknik',
                'prodi' => 'Teknik Informatika',
            ]]);
        $this->app->instance(SiakadService::class, $siakadService);

        $this->ssoSession($user, ['student'])
            ->get(route('profile.index'))
            ->assertOk()
            ->assertSee('Fakultas Teknik')
            ->assertSee('Teknik Informatika');
    }

    public function test_org_admin_from_sso_without_local_assignment_can_select_any_organization(): void
    {
        $user = User::factory()->create();
        $this->organization('BEM Fakultas Teknik');
        $secondOrganization = $this->organization('HIMA Teknik Informatika');

        $this->ssoSession($user, ['org_admin'], null, [
            'sso_mapped_roles' => ['org_admin'],
        ])->post(route('profile.organization.store'), [
            'organization_id' => $secondOrganization->id,
        ])
            ->assertRedirect(route('profile.index'))
            ->assertSessionHas('admin_organization_id', $secondOrganization->id);
    }

    public function test_super_admin_profile_shows_sso_app_registration(): void
    {
        $user = User::factory()->create();

        $ssoService = Mockery::mock(SSOService::class);
        $ssoService->shouldReceive('getAppAccess')
            ->once()
            ->with('token-uji')
            ->andReturn([
                'app' => ['name' => '8003', 'client_id' => 'client-uji'],
                'roles' => [['id' => 1, 'name' => 'super-admin']],
                'permissions' => [['id' => 2, 'name' => '8003.dashboard.read', 'roles' => [1]]],
            ]);
        $this->app->instance(SSOService::class, $ssoService);

        $this->ssoSession($user, ['super_admin'], null, [
            'sso_token' => 'token-uji',
        ])->get(route('profile.index'))
            ->assertOk()
            ->assertSee('Registrasi Aplikasi di SSO')
            ->assertSee('8003')
            ->assertSee('super-admin')
            ->assertSee('8003.dashboard.read');
    }

    public function test_choose_role_and_choose_organization_pages_no_longer_exist(): void
    {
        $this->assertFalse(Route::has('sso.choose-role.show'));
        $this->assertFalse(Route::has('sso.choose-role.store'));
        $this->assertFalse(Route::has('sso.choose-organization.show'));
        $this->assertFalse(Route::has('sso.choose-organization.store'));
    }

    private function ssoSession(User $user, array $roles, ?int $organizationId = null, array $extraSession = []): self
    {
        return $this->withSession(array_merge([
            'sso_authenticated' => true,
            'available_roles' => $roles,
            'user_role' => $roles[0] ?? 'student',
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'admin_organization_id' => $organizationId,
        ], $extraSession));
    }

    private function organization(string $name): Organization
    {
        return Organization::create([
            'name' => $name,
            'category' => 'BEM',
            'faculty' => 'Fakultas Teknik',
            'is_active' => true,
        ]);
    }
}

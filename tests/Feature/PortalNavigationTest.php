<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PortalNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_redirects_to_beasiswa_portal(): void
    {
        config(['portal.url' => 'https://portal.example.test/portal']);

        $this->get('/')->assertRedirect('https://portal.example.test/portal');
    }

    public function test_logout_does_not_log_out_of_sso(): void
    {
        config(['portal.url' => 'https://portal.example.test/portal']);
        Http::fake();

        $this->withSession(['sso_token' => 'example-token'])
            ->post(route('sso.logout'))
            ->assertRedirect('https://portal.example.test/portal');

        Http::assertNothingSent();
    }

    public function test_student_can_view_empty_organization_list(): void
    {
        $this->withSession([
            'sso_authenticated' => true,
            'user_role' => 'student',
            'user_id' => 123,
        ])->get(route('student.organizations.index'))
            ->assertOk()
            ->assertSee('Anda belum tergabung dalam organisasi manapun.')
            ->assertSee('Buka menu navigasi');
    }

    public function test_organization_logo_uses_an_accessible_dialog(): void
    {
        $this->withSession(['user_role' => 'org_admin', 'admin_organization_id' => 1]);

        $this->view('layouts.app', [
            'sidebarOrg' => (object) ['name' => 'Organisasi', 'logo_url' => '/logo.png'],
            'errors' => new \Illuminate\Support\ViewErrorBag(),
        ])->assertSee('aria-label="Perbesar logo Organisasi"', false)
            ->assertSee('<dialog', false)
            ->assertSee('showModal()', false);
    }
}

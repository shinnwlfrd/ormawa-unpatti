<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_reset_screens_are_not_available_in_this_sso_only_application(): void
    {
        $this->get('/forgot-password')->assertNotFound();
        $this->get('/reset-password/some-token')->assertNotFound();
    }

    public function test_credentials_are_managed_by_sso_not_by_this_application(): void
    {
        $this->assertFalse(Schema::hasColumn('users', 'password'));

        config([
            'sso.siakad.base_url' => 'https://sso.example.test',
            'sso.siakad.client_id' => 'test-client',
            'sso.siakad.redirect_uri' => 'https://app.example.test/sso/callback',
            'sso.siakad.scopes' => 'openid,profile,email',
        ]);

        $this->get(route('sso.login'))->assertRedirect();
    }
}

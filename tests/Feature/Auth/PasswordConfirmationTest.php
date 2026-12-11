<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PasswordConfirmationTest extends TestCase
{
    use RefreshDatabase;

    public function test_confirm_password_screen_is_not_available_in_this_sso_only_application(): void
    {
        $this->get('/confirm-password')->assertNotFound();
    }

    public function test_protected_pages_require_an_sso_session(): void
    {
        $this->get(route('profile.index'))
            ->assertRedirect(route('home'));
    }
}

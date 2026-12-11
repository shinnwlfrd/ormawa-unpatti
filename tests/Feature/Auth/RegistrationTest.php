<?php

namespace Tests\Feature\Auth;

use App\Services\SSOService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_is_not_available_in_this_sso_only_application(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_new_users_are_created_from_the_sso_callback(): void
    {
        $email = 'mahasiswa.baru@student.unpatti.ac.id';

        $ssoService = Mockery::mock(SSOService::class);
        $ssoService->shouldReceive('exchangeCodeForTokens')
            ->once()
            ->andReturn(['access_token' => 'test-token']);
        $ssoService->shouldReceive('getMeProfile')->andReturnNull();
        $ssoService->shouldReceive('getUserInfo')
            ->once()
            ->andReturn([
                'user_id' => 'sso-mahasiswa-baru',
                'email' => $email,
                'name' => 'Mahasiswa Baru',
                'nim' => '202690001',
            ]);

        $this->app->instance(SSOService::class, $ssoService);

        $this->get(route('sso.callback', ['code' => 'test-code']))
            ->assertRedirect(route('student.organizations.index'))
            ->assertSessionHas('user_role', 'student');

        $this->assertDatabaseHas('users', [
            'email' => $email,
            'nim' => '202690001',
        ]);
    }
}

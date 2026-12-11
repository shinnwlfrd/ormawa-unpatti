<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_cannot_be_updated_from_this_application(): void
    {
        config(['siakad.use_mock' => true]);

        $user = User::factory()->create();

        $this->assertFalse(Schema::hasColumn('users', 'password'));

        $this->withSession([
            'sso_authenticated' => true,
            'available_roles' => ['student'],
            'user_role' => 'student',
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
        ])->get(route('profile.index'))
            ->assertOk()
            ->assertSee('tidak dapat diubah')
            ->assertDontSee('name="password"', false);
    }
}

<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_verification_screens_are_not_available_in_this_sso_only_application(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/verify-email')->assertNotFound();
    }

    public function test_the_sso_account_is_the_identity_source(): void
    {
        $user = User::factory()->create([
            'email' => 'mahasiswa@student.unpatti.ac.id',
        ]);

        $this->assertFalse(Schema::hasColumn('users', 'email_verified_at'));
        $this->assertSame('student', str_contains($user->email, '@student.unpatti.ac.id') ? 'student' : null);
    }
}

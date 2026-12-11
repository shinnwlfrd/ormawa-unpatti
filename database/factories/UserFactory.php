<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * Pengguna aplikasi ini adalah akun SSO (shadow user), sehingga factory
     * hanya mengisi kolom yang benar-benar ada pada tabel users.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sso_id' => 'sso_'.fake()->unique()->uuid(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'nim' => fake()->unique()->numerify('2026####'),
            'mobile' => fake()->numerify('08##########'),
            'photo_url' => null,
            'raw_data' => null,
        ];
    }
}

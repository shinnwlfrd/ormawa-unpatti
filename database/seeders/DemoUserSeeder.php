<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'demo@demo.test'],
            [
                'sso_id' => 'sso_demo',
                'name' => 'Demo SuperAdmin',
                'nim' => null,
            ]
        );

        User::firstOrCreate(
            ['email' => '202351041@student.unpatti.ac.id'],
            [
                'sso_id' => 'sso_202351041',
                'name' => '202351041',
                'nim' => '202351041',
            ]
        );

        $this->command->info("Demo user ready: demo@demo.test");
        $this->command->info("SSO superadmin ready: 202351041@student.unpatti.ac.id");
        $this->command->info("Pastikan kedua email sudah ada di config/superadmin.php");
    }
}

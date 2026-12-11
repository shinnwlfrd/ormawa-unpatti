<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\OrganizationAdmin;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Memberi akun SSO yang sudah ada akses ke seluruh halaman aplikasi:
 * super admin (melalui config/superadmin.php), mahasiswa (domain email
 *
 * @student.unpatti.ac.id), dan admin organisasi (penugasan di bawah ini).
 *
 * Akun yang dikonfigurasi: Glori Warahuwena <202351041@student.unpatti.ac.id>.
 * Jalankan: php artisan db:seed --class=AkunSSOAllAccessSeeder
 */
class AkunSSOAllAccessSeeder extends Seeder
{
    public function run(): void
    {
        $email = '202351041@student.unpatti.ac.id';

        $user = User::where('email', $email)->first() ?? new User(['email' => $email]);
        $user->forceFill([
            'nim' => '202351041',
            'sso_id' => 'sso_202351041',
            'name' => 'Glori Warahuwena',
        ])->save();

        $organizations = Organization::where('is_active', true)
            ->orderBy('id')
            ->limit(2)
            ->get();

        if ($organizations->isEmpty()) {
            $this->command->warn('Belum ada organisasi aktif; penugasan admin organisasi dilewati.');

            return;
        }

        foreach ($organizations as $organization) {
            OrganizationAdmin::firstOrCreate(
                [
                    'sso_email' => $email,
                    'organization_id' => $organization->id,
                ],
                [
                    'sso_name' => $user->name,
                    'is_active' => true,
                    'assigned_at' => now(),
                ]
            );
        }

        $this->command->info("Akun {$email} kini memiliki role: super_admin, org_admin ("
            .$organizations->pluck('name')->join(', ').'), student.');
    }
}

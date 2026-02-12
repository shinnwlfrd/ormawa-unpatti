<?php

namespace Database\Seeders;

use App\Models\ActivityMatrix;
use App\Models\BudgetDetail;
use App\Models\Division;
use App\Models\Member;
use App\Models\Organization;
use App\Models\OrganizationAdmin;
use App\Models\Period;
use App\Models\PriorityProgram;
use App\Models\User;
use App\Models\WorkProgram;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create sample users
        $users = [];
        $studentData = [
            ['name' => 'Ahmad Rizky', 'nim' => '202351001'],
            ['name' => 'Siti Nurhaliza', 'nim' => '202351002'],
            ['name' => 'Budi Santoso', 'nim' => '202351003'],
            ['name' => 'Dewi Lestari', 'nim' => '202351004'],
            ['name' => 'Eko Prasetyo', 'nim' => '202351005'],
            ['name' => 'Fatimah Zahra', 'nim' => '202351006'],
            ['name' => 'Galih Pratama', 'nim' => '202351007'],
            ['name' => 'Hana Pertiwi', 'nim' => '202351008'],
            ['name' => 'Irfan Maulana', 'nim' => '202351009'],
            ['name' => 'Jasmine Putri', 'nim' => '202351010'],
            ['name' => 'Kevin Wijaya', 'nim' => '202351011'],
            ['name' => 'Layla Safitri', 'nim' => '202351012'],
            ['name' => 'Muhammad Faisal', 'nim' => '202351013'],
            ['name' => 'Nadia Rahmawati', 'nim' => '202351014'],
            ['name' => 'Oscar Tanaka', 'nim' => '202351015'],
            ['name' => 'Putri Handayani', 'nim' => '202351016'],
            ['name' => 'Reza Firmansyah', 'nim' => '202351017'],
            ['name' => 'Sarah Amalia', 'nim' => '202351018'],
            ['name' => 'Taufik Hidayat', 'nim' => '202351019'],
            ['name' => 'Umar Faruq', 'nim' => '202351020'],
        ];

        foreach ($studentData as $data) {
            $users[] = User::create([
                'sso_id' => 'sso_' . $data['nim'],
                'email' => $data['nim'] . '@student.unpatti.ac.id',
                'name' => $data['name'],
                'nim' => $data['nim'],
            ]);
        }

        // Create super admin user
        $superAdmin = User::create([
            'sso_id' => 'sso_202351051',
            'email' => '202351051@student.unpatti.ac.id',
            'name' => 'Super Admin',
            'nim' => '202351051',
        ]);

        // Create organizations
        $orgs = [
            [
                'name' => 'BEM Fakultas Teknik',
                'category' => 'BEM',
                'faculty' => 'Fakultas Teknik',
                'description' => 'Badan Eksekutif Mahasiswa Fakultas Teknik Universitas Pattimura merupakan organisasi tertinggi di tingkat fakultas yang berperan sebagai wadah aspirasi mahasiswa.',
            ],
            [
                'name' => 'HIMA Teknik Informatika',
                'category' => 'HIMA',
                'faculty' => 'Fakultas Teknik',
                'description' => 'Himpunan Mahasiswa Teknik Informatika merupakan organisasi kemahasiswaan yang menaungi seluruh mahasiswa program studi Teknik Informatika.',
            ],
            [
                'name' => 'UKM Paduan Suara',
                'category' => 'UKM',
                'faculty' => null,
                'description' => 'Unit Kegiatan Mahasiswa Paduan Suara Universitas Pattimura yang aktif dalam kegiatan seni dan budaya.',
            ],
            [
                'name' => 'ORMAWA Fakultas Hukum',
                'category' => 'ORMAWA',
                'faculty' => 'Fakultas Hukum',
                'description' => 'Organisasi Mahasiswa Fakultas Hukum yang bergerak dalam bidang pengembangan ilmu hukum dan advokasi mahasiswa.',
            ],
            [
                'name' => 'Komunitas Fotografi',
                'category' => 'KOMUNITAS',
                'faculty' => null,
                'description' => 'Komunitas mahasiswa yang memiliki minat dan bakat dalam bidang fotografi dan videografi.',
            ],
        ];

        foreach ($orgs as $index => $orgData) {
            $org = Organization::create([
                'name' => $orgData['name'],
                'slug' => Str::slug($orgData['name']),
                'category' => $orgData['category'],
                'faculty' => $orgData['faculty'],
                'description' => $orgData['description'],
                'email' => [
                    ['email' => strtolower(str_replace(' ', '', $orgData['name'])) . '@unpatti.ac.id', 'description' => 'Email Resmi'],
                ],
                'phone' => [
                    ['phone' => '081234567' . str_pad($index, 3, '0', STR_PAD_LEFT), 'description' => 'WhatsApp Ketua'],
                ],
                'is_active' => true,
            ]);

            // Create admin for each org
            OrganizationAdmin::create([
                'organization_id' => $org->id,
                'sso_email' => $users[$index * 4]->email,
                'sso_name' => $users[$index * 4]->name,
                'is_active' => true,
                'assigned_at' => now(),
            ]);

            // Create period
            $period = Period::create([
                'organization_id' => $org->id,
                'name' => '2025/2026',
                'start_date' => '2025-01-01',
                'end_date' => '2026-12-31',
                'is_active' => true,
            ]);

            // Create divisions
            $divNames = ['Bidang Akademik', 'Bidang Keorganisasian', 'Bidang Minat dan Bakat'];
            $divisions = [];
            foreach ($divNames as $order => $divName) {
                $divisions[] = Division::create([
                    'organization_id' => $org->id,
                    'period_id' => $period->id,
                    'name' => $divName,
                    'description' => "Divisi {$divName} bertanggung jawab atas program-program terkait.",
                    'order' => $order + 1,
                ]);
            }

            // Add members with different roles
            $roles = ['ketua', 'wakil_ketua', 'sekretaris', 'bendahara'];
            $memberOffset = $index * 4;
            foreach ($roles as $roleIndex => $role) {
                $userIndex = $memberOffset + $roleIndex;
                if (isset($users[$userIndex])) {
                    Member::create([
                        'organization_id' => $org->id,
                        'period_id' => $period->id,
                        'user_id' => $users[$userIndex]->id,
                        'nim' => $users[$userIndex]->nim,
                        'role' => $role,
                        'division_id' => null,
                        'status' => 'active',
                        'join_date' => '2025-01-15',
                    ]);
                }
            }

            // Add division heads and members
            foreach ($divisions as $divIndex => $div) {
                $ketuaBidangIndex = $memberOffset + 4 + $divIndex;
                // We may run out of unique users, so guard
                if ($ketuaBidangIndex < count($users) && !Member::where('organization_id', $org->id)->where('user_id', $users[$ketuaBidangIndex]->id)->exists()) {
                    // Skip if user already a member of another org for this example
                }
            }

            // Create a work program
            $wp = WorkProgram::create([
                'organization_id' => $org->id,
                'period_id' => $period->id,
                'program_type' => 'general',
                'title' => "Program Kerja {$org->name} Tahun 2025",
                'year' => 2025,
            ]);

            PriorityProgram::create([
                'work_program_id' => $wp->id,
                'program_name' => 'Peningkatan Kualitas Akademik',
                'target_description' => 'Meningkatkan prestasi akademik mahasiswa melalui kegiatan tutorial dan bimbingan belajar',
                'implementation_time' => 'Januari - Juni 2025',
                'order' => 1,
            ]);

            PriorityProgram::create([
                'work_program_id' => $wp->id,
                'program_name' => 'Pengembangan Soft Skill',
                'target_description' => 'Mengembangkan kemampuan soft skill mahasiswa melalui workshop dan pelatihan',
                'implementation_time' => 'Maret - November 2025',
                'order' => 2,
            ]);

            ActivityMatrix::create([
                'work_program_id' => $wp->id,
                'program_name' => 'Peningkatan Kualitas Akademik',
                'activity_name' => 'Workshop Penulisan Ilmiah',
                'achievement_indicator' => 'Terlaksananya workshop dengan peserta minimal 50 mahasiswa',
                'achievement_target' => '50 peserta',
                'implementation_time' => 'Maret 2025',
                'budget' => 2500000,
                'order' => 1,
            ]);

            ActivityMatrix::create([
                'work_program_id' => $wp->id,
                'program_name' => 'Pengembangan Soft Skill',
                'activity_name' => 'Pelatihan Leadership',
                'achievement_indicator' => 'Terlaksananya pelatihan kepemimpinan bagi pengurus',
                'achievement_target' => '30 peserta',
                'implementation_time' => 'April 2025',
                'budget' => 3000000,
                'order' => 2,
            ]);

            BudgetDetail::create([
                'work_program_id' => $wp->id,
                'activity_description' => 'Sewa tempat dan perlengkapan',
                'volume' => 2,
                'unit' => 'Kegiatan',
                'total_cost' => 3000000,
                'order' => 1,
            ]);

            BudgetDetail::create([
                'work_program_id' => $wp->id,
                'activity_description' => 'Konsumsi peserta',
                'volume' => 80,
                'unit' => 'Orang',
                'total_cost' => 1600000,
                'order' => 2,
            ]);

            BudgetDetail::create([
                'work_program_id' => $wp->id,
                'activity_description' => 'Honorarium narasumber',
                'volume' => 2,
                'unit' => 'Orang',
                'total_cost' => 900000,
                'order' => 3,
            ]);
        }
    }
}

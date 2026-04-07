<?php

namespace Database\Seeders;

use App\Models\Division;
use App\Models\Member;
use App\Models\Organization;
use App\Models\OrganizationAdmin;
use App\Models\Period;
use App\Models\User;
use App\Models\WorkProgram;
use App\Services\SiakadService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Fetch real students from SIAKAD API
        $siakad = app(SiakadService::class);
        $result = $siakad->listStudents(1, 100);
        $apiStudents = $result['data'] ?? [];

        if (!empty($apiStudents)) {
            $this->command->info('Ditemukan ' . count($apiStudents) . ' mahasiswa dari SIAKAD API.');
        } else {
            $this->command->warn('SIAKAD API tidak tersedia.');
        }

        // Tambahkan 50 mahasiswa dummy
        $dummyFirstNames = ['Andi', 'Budi', 'Citra', 'Dewi', 'Eko', 'Fitri', 'Gunawan', 'Hana', 'Irfan', 'Julia', 'Kevin', 'Lina', 'Muhammad', 'Nadia', 'Oscar', 'Putri', 'Rendi', 'Sinta', 'Taufik', 'Umi', 'Vino', 'Wulan', 'Xena', 'Yusuf', 'Zahra', 'Agus', 'Bella', 'Chandra', 'Dian', 'Elsa', 'Fajar', 'Gita', 'Hendra', 'Indah', 'Joko', 'Kartika', 'Leo', 'Maya', 'Nurul', 'Oki', 'Pandu', 'Qori', 'Rina', 'Surya', 'Tari', 'Udin', 'Vera', 'Wahyu', 'Yanti', 'Zaki'];
        $dummyLastNames = ['Wijaya', 'Santoso', 'Lestari', 'Rahayu', 'Prasetyo', 'Handayani', 'Putra', 'Sari', 'Hakim', 'Permata', 'Susanto', 'Marlina', 'Rizki', 'Amelia', 'Tanaka', 'Firmansyah', 'Hidayat', 'Kalsum', 'Setiawan', 'Wibowo'];

        foreach ($dummyFirstNames as $i => $firstName) {
            $nim = '202600' . str_pad($i + 1, 4, '0', STR_PAD_LEFT);
            $lastName = $dummyLastNames[$i % count($dummyLastNames)];
            $apiStudents[] = ['nim' => $nim, 'name' => "{$firstName} {$lastName}"];
        }

        $this->command->info('Total mahasiswa (API + dummy): ' . count($apiStudents));

        // Create User records
        $users = [];
        foreach ($apiStudents as $student) {
            $nim = $student['nim'] ?? null;
            if (!$nim) {
                continue;
            }

            $users[] = User::create([
                'sso_id' => 'sso_' . $nim,
                'email' => $nim . '@student.unpatti.ac.id',
                'name' => $student['name'] ?? $nim,
                'nim' => $nim,
            ]);
        }

        $this->command->info('Dibuat ' . count($users) . ' user.');

        // Create 20 organizations
        $orgs = [
            ['name' => 'BEM Fakultas Teknik', 'category' => 'BEM', 'faculty' => 'Fakultas Teknik'],
            ['name' => 'HIMA Teknik Informatika', 'category' => 'HIMA', 'faculty' => 'Fakultas Teknik'],
            ['name' => 'UKM Paduan Suara', 'category' => 'UKM', 'faculty' => null],
            ['name' => 'BEM Fakultas Hukum', 'category' => 'BEM', 'faculty' => 'Fakultas Hukum'],
            ['name' => 'HIMA Teknik Sipil', 'category' => 'HIMA', 'faculty' => 'Fakultas Teknik'],
            ['name' => 'UKM Pramuka', 'category' => 'UKM', 'faculty' => null],
            ['name' => 'BEM Fakultas Sains dan Teknologi', 'category' => 'BEM', 'faculty' => 'Fakultas Sains dan Teknologi'],
            ['name' => 'HIMA Manajemen', 'category' => 'HIMA', 'faculty' => 'Fakultas Ekonomi dan Bisnis'],
            ['name' => 'BEM Fakultas Kedokteran', 'category' => 'BEM', 'faculty' => 'Fakultas Kedokteran'],
            ['name' => 'HIMA Akuntansi', 'category' => 'HIMA', 'faculty' => 'Fakultas Ekonomi dan Bisnis'],
            ['name' => 'UKM Basket', 'category' => 'UKM', 'faculty' => null],
            ['name' => 'BEM Fakultas Keguruan dan Ilmu Pendidikan', 'category' => 'BEM', 'faculty' => 'Fakultas Keguruan dan Ilmu Pendidikan'],
            ['name' => 'HIMA Teknik Mesin', 'category' => 'HIMA', 'faculty' => 'Fakultas Teknik'],
            ['name' => 'UKM Teater', 'category' => 'UKM', 'faculty' => null],
            ['name' => 'HIMA Ilmu Hukum', 'category' => 'HIMA', 'faculty' => 'Fakultas Hukum'],
            ['name' => 'UKM Fotografi', 'category' => 'UKM', 'faculty' => null],
            ['name' => 'BEM Fakultas Ekonomi dan Bisnis', 'category' => 'BEM', 'faculty' => 'Fakultas Ekonomi dan Bisnis'],
            ['name' => 'HIMA Matematika', 'category' => 'HIMA', 'faculty' => 'Fakultas Sains dan Teknologi'],
            ['name' => 'UKM Debat Bahasa Inggris', 'category' => 'UKM', 'faculty' => null],
            ['name' => 'HIMA Biologi', 'category' => 'HIMA', 'faculty' => 'Fakultas Sains dan Teknologi'],
        ];

        // Division names by category
        $divisionSets = [
            'BEM' => ['Bidang Akademik', 'Bidang Keorganisasian', 'Bidang Minat dan Bakat', 'Bidang Sosial dan Politik', 'Bidang Humas dan Komunikasi', 'Bidang Kesejahteraan Mahasiswa'],
            'HIMA' => ['Bidang Akademik', 'Bidang Keorganisasian', 'Bidang Minat dan Bakat', 'Bidang Kewirausahaan', 'Bidang Hubungan Masyarakat'],
            'UKM' => ['Bidang Latihan', 'Bidang Event', 'Bidang Perlengkapan', 'Bidang Humas', 'Bidang Dana Usaha'],
        ];

        // Work program templates by category
        $programTemplates = [
            'BEM' => [
                ['title' => 'Musyawarah Besar Mahasiswa', 'type' => 'general'],
                ['title' => 'Pelatihan Kepemimpinan', 'type' => 'general'],
                ['title' => 'Dialog Bersama Dekan', 'type' => 'general'],
                ['title' => 'Kajian Akademik Bulanan', 'type' => 'division'],
                ['title' => 'Turnamen Olahraga', 'type' => 'division'],
                ['title' => 'Bakti Sosial', 'type' => 'division'],
            ],
            'HIMA' => [
                ['title' => 'Seminar Nasional', 'type' => 'general'],
                ['title' => 'Workshop Keahlian', 'type' => 'division'],
                ['title' => 'Kunjungan Industri', 'type' => 'general'],
                ['title' => 'Kompetisi Karya Ilmiah', 'type' => 'division'],
                ['title' => 'Penerimaan Anggota Baru', 'type' => 'general'],
            ],
            'UKM' => [
                ['title' => 'Latihan Rutin Mingguan', 'type' => 'general'],
                ['title' => 'Pentas Seni Tahunan', 'type' => 'general'],
                ['title' => 'Festival Seni dan Budaya', 'type' => 'division'],
                ['title' => 'Pengadaan Alat', 'type' => 'division'],
            ],
        ];

        shuffle($users);

        $createdOrgs = [];
        foreach ($orgs as $index => $orgData) {
            $org = Organization::create([
                'name' => $orgData['name'],
                'slug' => Str::slug($orgData['name']),
                'category' => $orgData['category'],
                'faculty' => $orgData['faculty'],
                'description' => "Organisasi {$orgData['name']} Universitas Pattimura.",
                'email' => [
                    ['email' => strtolower(str_replace(' ', '', $orgData['name'])) . '@unpatti.ac.id', 'description' => 'Email Resmi'],
                ],
                'phone' => [
                    ['phone' => '081234567' . str_pad($index, 3, '0', STR_PAD_LEFT), 'description' => 'WhatsApp'],
                ],
                'is_active' => true,
            ]);

            $period = Period::create([
                'organization_id' => $org->id,
                'name' => '2025/2026',
                'start_date' => '2025-01-01',
                'end_date' => '2026-12-31',
                'is_active' => true,
            ]);

            // Create divisions
            $divNames = $divisionSets[$orgData['category']];
            $divisions = [];
            foreach ($divNames as $order => $divName) {
                $divisions[] = Division::create([
                    'organization_id' => $org->id,
                    'period_id' => $period->id,
                    'name' => $divName,
                    'description' => "Divisi {$divName} - {$org->name}",
                    'order' => $order + 1,
                ]);
            }

            // Create work programs
            $programs = $programTemplates[$orgData['category']];
            foreach ($programs as $progData) {
                $wp = WorkProgram::create([
                    'organization_id' => $org->id,
                    'period_id' => $period->id,
                    'program_type' => $progData['type'],
                    'title' => $progData['title'],
                    'year' => 2025,
                ]);

                if ($progData['type'] === 'division' && !empty($divisions)) {
                    $randomDivs = collect($divisions)->random(rand(1, min(2, count($divisions))));
                    if (!$randomDivs instanceof \Illuminate\Support\Collection) {
                        $randomDivs = collect([$randomDivs]);
                    }
                    $wp->divisions()->attach($randomDivs->pluck('id'));
                }
            }

            $createdOrgs[] = ['org' => $org, 'period' => $period, 'divisions' => $divisions];
            $this->command->info("'{$org->name}': " . count($divisions) . ' divisi, ' . count($programs) . ' proker.');
        }

        // Org admins
        $roles = ['ketua', 'wakil_ketua', 'sekretaris', 'bendahara', 'anggota'];
        foreach ($createdOrgs as $orgIndex => $orgInfo) {
            if (isset($users[$orgIndex])) {
                OrganizationAdmin::create([
                    'organization_id' => $orgInfo['org']->id,
                    'sso_email' => $users[$orgIndex]->email,
                    'sso_name' => $users[$orgIndex]->name,
                    'is_active' => true,
                    'assigned_at' => now(),
                ]);
            }
        }

        // Assign every student to random orgs
        foreach ($users as $user) {
            $orgCount = rand(1, min(3, count($createdOrgs)));
            $selectedOrgs = collect($createdOrgs)->random($orgCount);

            if (!$selectedOrgs instanceof \Illuminate\Support\Collection) {
                $selectedOrgs = collect([$selectedOrgs]);
            }

            foreach ($selectedOrgs as $orgInfo) {
                $org = $orgInfo['org'];
                $period = $orgInfo['period'];
                $divisions = $orgInfo['divisions'];

                if (Member::where('organization_id', $org->id)->where('user_id', $user->id)->exists()) {
                    continue;
                }

                $existingMemberCount = Member::where('organization_id', $org->id)->count();
                $role = $existingMemberCount < 4 ? $roles[$existingMemberCount] : 'anggota';
                $divisionId = $role === 'anggota' ? $divisions[array_rand($divisions)]->id : null;

                Member::create([
                    'organization_id' => $org->id,
                    'period_id' => $period->id,
                    'user_id' => $user->id,
                    'nim' => $user->nim,
                    'role' => $role,
                    'division_id' => $divisionId,
                    'status' => 'active',
                    'join_date' => '2025-01-15',
                ]);
            }
        }

        // Seed demo superadmin user
        $this->call(DemoUserSeeder::class);

        $this->command->info('=== SELESAI ===');
        $this->command->info(Organization::count() . ' organisasi, ' . Member::count() . ' anggota, ' . Division::count() . ' divisi, ' . WorkProgram::count() . ' program kerja.');
    }
}

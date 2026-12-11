<?php

namespace Database\Seeders;

use App\Models\BudgetDetail;
use App\Models\Member;
use App\Models\Organization;
use App\Models\PriorityProgram;
use App\Models\User;
use App\Models\WorkProgram;
use Illuminate\Database\Seeder;

/**
 * Data tambahan untuk penilaian tampilan organisasi mahasiswa.
 *
 * Melengkapi data yang sudah ada (organisasi, divisi, program) dengan
 * mahasiswa baru, penugasan anggota yang tersebar, rincian anggaran
 * program, dan program prioritas. Idempoten: aman dijalankan berulang.
 *
 * Jalankan: php artisan db:seed --class=PenilaianOrganisasiSeeder
 */
class PenilaianOrganisasiSeeder extends Seeder
{
    public function run(): void
    {
        $organizations = Organization::with(['periods', 'divisions'])->get();

        if ($organizations->isEmpty()) {
            $this->command->warn('Tabel organizations kosong. Jalankan DatabaseSeeder terlebih dahulu.');

            return;
        }

        mt_srand(42);

        $students = $this->seedStudents();
        $this->seedMemberships($students, $organizations);
        $this->seedBudgets();
        $this->seedPriorityPrograms();

        $this->command->info('Seeder penilaian organisasi selesai: '
            .$students->count().' mahasiswa, '
            .Member::count().' anggota, '
            .BudgetDetail::count().' rincian anggaran, '
            .PriorityProgram::count().' program prioritas.');
    }

    /**
     * Mahasiswa demo baru plus mahasiswa pemilik akun SSO yang dipakai menilai.
     */
    private function seedStudents(): \Illuminate\Support\Collection
    {
        $names = [
            'Maria Adriana Latuconina', 'Yohanis Patty', 'Siti Rahmawati', 'Budi Santoso',
            'Maria Ulfa Hia', 'Petrus Kaya', 'Dewi Anggraini', 'Rudi Hartono',
            'Agustina Ririhena', 'Fransiskus Nara', 'Lilis Suryani', 'Dominggus Wainggai',
            'Renata Hutabarat', 'Samuel Pattinama', 'Elisabeth Tuanakotta', 'Yusuf Manuputty',
            'Kartika Sari', 'Hendrikus Berhitu', 'Nur Aini', 'Stefanus Mambrasar',
            'Theresia Laisina', 'Oktavianus Rumahorbo', 'Fitri Ramadani', 'Melkianus Saija',
            'Ahmad Fauzi', 'Siti Nurhaliza', 'Dewi Lestari', 'Rizki Pratama',
            'Amelia Putri', 'Fajar Setiawan', 'Indah Permatasari', 'Yusuf Habibie',
            'Nurul Aini', 'Rafi Ahmad', 'Dimas Prasetyo', 'Lina Marliana',
            'Hendra Wijaya', 'Putri Rahayu', 'Andi Saputra', 'Maya Anggraini',
            'Irfan Maulana', 'Citra Dewi', 'Rahmat Hidayat', 'Sari Wulandari',
        ];

        $students = collect();

        $glori = User::where('email', '202351041@student.unpatti.ac.id')->first()
            ?? User::where('nim', '202351041')->first()
            ?? new User(['email' => '202351041@student.unpatti.ac.id']);
        $glori->forceFill([
            'nim' => '202351041',
            'sso_id' => 'sso_202351041',
            'name' => 'Glori Warahuwena',
        ])->save();
        $students->push($glori);

        foreach ($names as $index => $name) {
            $nim = sprintf('20261%04d', $index + 1);

            $students->push(User::updateOrCreate(
                ['email' => $nim.'@student.unpatti.ac.id'],
                [
                    'nim' => $nim,
                    'sso_id' => 'sso_'.$nim,
                    'name' => $name,
                ]
            ));
        }

        return $students;
    }

    /**
     * Sebarkan mahasiswa sebagai anggota organisasi dengan peran bergilir,
     * tanpa menumpuk ketua pada organisasi yang sama.
     */
    private function seedMemberships($students, $organizations): void
    {
        $roles = ['ketua', 'wakil_ketua', 'sekretaris', 'bendahara', 'ketua_bidang', 'koordinator', 'anggota'];

        $organizations = $organizations->sortBy('id')->values();

        foreach ($students as $studentIndex => $student) {
            $orgCount = 1 + ($studentIndex % 3);
            $startOffset = ($studentIndex * 7) % $organizations->count();
            $selected = collect();
            for ($i = 0; $i < $orgCount; $i++) {
                $selected->push($organizations[($startOffset + $i) % $organizations->count()]);
            }

            foreach ($selected as $orgIndex => $organization) {
                $period = $organization->periods->firstWhere('is_active', true)
                    ?? $organization->periods->first();

                if (! $period) {
                    continue;
                }

                $existingCount = Member::where('organization_id', $organization->id)
                    ->where('period_id', $period->id)
                    ->count();
                $role = $existingCount < count($roles) - 1 ? $roles[$existingCount] : 'anggota';

                $divisionId = null;
                if ($role === 'anggota' && $organization->divisions->isNotEmpty()) {
                    $divisionId = $organization->divisions->random()->id;
                }

                Member::firstOrCreate(
                    [
                        'organization_id' => $organization->id,
                        'period_id' => $period->id,
                        'user_id' => $student->id,
                    ],
                    [
                        'nim' => $student->nim,
                        'role' => $role,
                        'division_id' => $divisionId,
                        'status' => 'active',
                        'join_date' => now()->subMonths(mt_rand(1, 10))->toDateString(),
                    ]
                );
            }
        }
    }

    private function seedBudgets(): void
    {
        $templates = [
            ['activity_description' => 'Konsumsi peserta dan panitia', 'unit' => 'paket'],
            ['activity_description' => 'Honor narasumber dan pemateri', 'unit' => 'orang'],
            ['activity_description' => 'Cetak spanduk dan backdrop', 'unit' => 'buah'],
            ['activity_description' => 'Sewa tempat dan peralatan', 'unit' => 'kegiatan'],
            ['activity_description' => 'Dokumentasi dan publikasi', 'unit' => 'paket'],
            ['activity_description' => 'Alat tulis dan perlengkapan peserta', 'unit' => 'paket'],
            ['activity_description' => 'Transportasi dan akomodasi', 'unit' => 'orang'],
            ['activity_description' => 'Sertifikat dan plakat penghargaan', 'unit' => 'buah'],
        ];

        foreach (WorkProgram::all() as $programIndex => $program) {
            if ($program->budgetDetails()->exists()) {
                continue;
            }

            $itemCount = 2 + ($programIndex % 3);
            for ($i = 0; $i < $itemCount; $i++) {
                $template = $templates[($programIndex + $i) % count($templates)];
                $volume = mt_rand(1, 40);
                $unitPrice = [25000, 50000, 75000, 100000, 150000, 250000][mt_rand(0, 5)];

                BudgetDetail::firstOrCreate(
                    [
                        'work_program_id' => $program->id,
                        'activity_description' => $template['activity_description'],
                    ],
                    [
                        'volume' => $volume,
                        'unit' => $template['unit'],
                        'total_cost' => $volume * $unitPrice,
                        'order' => $i + 1,
                    ]
                );
            }
        }
    }

    private function seedPriorityPrograms(): void
    {
        $targets = [
            'Seluruh anggota organisasi dan mahasiswa fakultas terkait',
            'Pengurus dan anggota baru organisasi',
            'Mahasiswa Universitas Pattimura',
            'Masyarakat sekitar kampus',
        ];
        $times = ['Semester Ganjil 2025', 'Semester Genap 2026', 'Tahun akademik 2025/2026'];

        WorkProgram::where('program_type', 'general')
            ->orderBy('organization_id')
            ->orderBy('id')
            ->get()
            ->groupBy('organization_id')
            ->each(function ($programs, $organizationId) use ($targets, $times) {
                foreach ($programs->take(2) as $index => $program) {
                    PriorityProgram::firstOrCreate(
                        ['work_program_id' => $program->id, 'program_name' => $program->title],
                        [
                            'target_description' => $targets[($program->id + $index) % count($targets)],
                            'implementation_time' => $times[$program->id % count($times)],
                            'order' => $index + 1,
                        ]
                    );
                }
            });
    }
}

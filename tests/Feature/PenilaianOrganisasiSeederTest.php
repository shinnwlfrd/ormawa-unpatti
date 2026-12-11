<?php

namespace Tests\Feature;

use App\Models\BudgetDetail;
use App\Models\Division;
use App\Models\Member;
use App\Models\Organization;
use App\Models\Period;
use App\Models\PriorityProgram;
use App\Models\User;
use App\Models\WorkProgram;
use Database\Seeders\PenilaianOrganisasiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PenilaianOrganisasiSeederTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function test_penilaian_organisasi_seeder_populates_students_members_and_budgets(): void
    {
        $organization = Organization::create([
            'name' => 'BEM Fakultas Teknik',
            'slug' => 'bem-fakultas-teknik',
            'category' => 'BEM',
            'faculty' => 'Fakultas Teknik',
            'is_active' => true,
        ]);

        $period = Period::create([
            'organization_id' => $organization->id,
            'name' => '2025/2026',
            'start_date' => '2025-01-01',
            'end_date' => '2026-12-31',
            'is_active' => true,
        ]);

        Division::create([
            'organization_id' => $organization->id,
            'period_id' => $period->id,
            'name' => 'Bidang Akademik',
            'order' => 1,
        ]);

        WorkProgram::create([
            'organization_id' => $organization->id,
            'period_id' => $period->id,
            'program_type' => 'general',
            'title' => 'Musyawarah Besar Mahasiswa',
            'year' => 2025,
        ]);

        $this->seed(PenilaianOrganisasiSeeder::class);

        $this->assertGreaterThanOrEqual(45, User::whereNotNull('nim')->count());
        $this->assertNotNull(User::where('nim', '202351041')->first());
        $this->assertGreaterThan(0, Member::count());
        $this->assertGreaterThan(0, BudgetDetail::count());
        $this->assertGreaterThan(0, PriorityProgram::count());
    }

    #[Test]
    public function test_penilaian_organisasi_seeder_is_idempotent(): void
    {
        $organization = Organization::create([
            'name' => 'BEM Fakultas Teknik',
            'slug' => 'bem-fakultas-teknik',
            'category' => 'BEM',
            'faculty' => 'Fakultas Teknik',
            'is_active' => true,
        ]);

        Period::create([
            'organization_id' => $organization->id,
            'name' => '2025/2026',
            'start_date' => '2025-01-01',
            'end_date' => '2026-12-31',
            'is_active' => true,
        ]);

        WorkProgram::create([
            'organization_id' => $organization->id,
            'period_id' => Period::first()->id,
            'program_type' => 'general',
            'title' => 'Musyawarah Besar Mahasiswa',
            'year' => 2025,
        ]);

        $this->seed(PenilaianOrganisasiSeeder::class);
        $countsAfterFirstRun = [
            'users' => User::count(),
            'members' => Member::count(),
            'budgets' => BudgetDetail::count(),
        ];

        $this->seed(PenilaianOrganisasiSeeder::class);

        $this->assertSame($countsAfterFirstRun['users'], User::count());
        $this->assertSame($countsAfterFirstRun['members'], Member::count());
        $this->assertSame($countsAfterFirstRun['budgets'], BudgetDetail::count());
    }
}

<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\Period;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class OrgAdminMemberStoreTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function test_member_name_falls_back_to_siakad_search_when_not_submitted(): void
    {
        config(['siakad.use_mock' => true]);

        $organization = Organization::create([
            'name' => 'BEM Fakultas Teknik',
            'category' => 'BEM',
            'faculty' => 'Fakultas Teknik',
            'is_active' => true,
        ]);

        $period = Period::create([
            'organization_id' => $organization->id,
            'name' => '2025/2026',
            'start_date' => '2025-01-01',
            'end_date' => '2027-12-31',
            'is_active' => true,
        ]);

        $this->withSession([
            'sso_authenticated' => true,
            'available_roles' => ['org_admin'],
            'user_role' => 'org_admin',
            'admin_organization_id' => $organization->id,
        ])->post(route('admin.members.store'), [
            'nim' => '202351001',
            'period_id' => $period->id,
            'role' => 'anggota',
            'division_id' => null,
            'join_date' => '2026-01-15',
        ])->assertRedirect(route('admin.members.index'));

        $this->assertDatabaseHas('users', [
            'nim' => '202351001',
            'name' => 'Ahmad Fadillah',
            'email' => '202351001@student.unpatti.ac.id',
        ]);
        $this->assertDatabaseHas('members', [
            'organization_id' => $organization->id,
            'nim' => '202351001',
            'role' => 'anggota',
        ]);
    }
}

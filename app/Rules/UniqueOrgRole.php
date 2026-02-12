<?php

namespace App\Rules;

use App\Models\Member;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UniqueOrgRole implements ValidationRule
{
    protected int $organizationId;
    protected int $periodId;
    protected ?int $excludeMemberId;
    protected ?int $divisionId;

    public function __construct(int $organizationId, int $periodId, ?int $divisionId = null, ?int $excludeMemberId = null)
    {
        $this->organizationId = $organizationId;
        $this->periodId = $periodId;
        $this->divisionId = $divisionId;
        $this->excludeMemberId = $excludeMemberId;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $uniqueRoles = ['ketua', 'wakil_ketua', 'sekretaris', 'bendahara'];

        if (in_array($value, $uniqueRoles)) {
            $query = Member::where('organization_id', $this->organizationId)
                ->where('period_id', $this->periodId)
                ->where('role', $value)
                ->where('status', 'active');

            if ($this->excludeMemberId) {
                $query->where('id', '!=', $this->excludeMemberId);
            }

            if ($query->exists()) {
                $roleLabel = Member::ROLE_LABELS[$value] ?? $value;
                $fail("Jabatan {$roleLabel} sudah terisi untuk organisasi dan periode ini.");
            }
        }

        if ($value === 'ketua_bidang' && $this->divisionId) {
            $query = Member::where('organization_id', $this->organizationId)
                ->where('period_id', $this->periodId)
                ->where('division_id', $this->divisionId)
                ->where('role', 'ketua_bidang')
                ->where('status', 'active');

            if ($this->excludeMemberId) {
                $query->where('id', '!=', $this->excludeMemberId);
            }

            if ($query->exists()) {
                $fail("Ketua Bidang sudah ada untuk divisi ini.");
            }
        }
    }
}

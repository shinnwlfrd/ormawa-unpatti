<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'organization_id',
        'period_id',
        'user_id',
        'nim',
        'role',
        'division_id',
        'status',
        'join_date',
        'exit_date',
        'exit_reason',
    ];

    protected $casts = [
        'join_date' => 'date',
        'exit_date' => 'date',
    ];

    const ROLE_PRIORITY = [
        'ketua' => 1,
        'wakil_ketua' => 2,
        'sekretaris' => 3,
        'bendahara' => 4,
        'ketua_bidang' => 5,
        'koordinator' => 6,
        'anggota' => 7,
    ];

    const ROLE_LABELS = [
        'ketua' => 'Ketua',
        'wakil_ketua' => 'Wakil Ketua',
        'sekretaris' => 'Sekretaris',
        'bendahara' => 'Bendahara',
        'ketua_bidang' => 'Ketua Bidang',
        'koordinator' => 'Koordinator',
        'anggota' => 'Anggota',
    ];

    const STATUS_LABELS = [
        'active' => 'Aktif',
        'inactive' => 'Tidak Aktif',
        'keluar' => 'Keluar',
    ];

    // Roles that are unique per organization (max 1)
    const UNIQUE_ORG_ROLES = ['ketua', 'wakil_ketua', 'sekretaris', 'bendahara'];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function period()
    {
        return $this->belongsTo(Period::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    public function scopeByPeriod($query, $periodId)
    {
        return $query->where('period_id', $periodId);
    }

    public function scopeOrderedByRole($query)
    {
        return $query->orderByRaw("FIELD(role, 'ketua', 'wakil_ketua', 'sekretaris', 'bendahara', 'ketua_bidang', 'koordinator', 'anggota')");
    }

    // Accessors
    public function getRoleLabelAttribute(): string
    {
        return self::ROLE_LABELS[$this->role] ?? $this->role;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getRolePriorityAttribute(): int
    {
        return self::ROLE_PRIORITY[$this->role] ?? 99;
    }

    public function getRoleBadgeColorAttribute(): string
    {
        return match ($this->role) {
            'ketua' => 'bg-red-100 text-red-800',
            'wakil_ketua' => 'bg-orange-100 text-orange-800',
            'sekretaris' => 'bg-blue-100 text-blue-800',
            'bendahara' => 'bg-green-100 text-green-800',
            'ketua_bidang' => 'bg-purple-100 text-purple-800',
            'koordinator' => 'bg-indigo-100 text-indigo-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            'active' => 'bg-green-100 text-green-800',
            'inactive' => 'bg-yellow-100 text-yellow-800',
            'keluar' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}

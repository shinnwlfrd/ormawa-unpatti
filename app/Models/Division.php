<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    protected $fillable = [
        'organization_id',
        'period_id',
        'name',
        'description',
        'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function period()
    {
        return $this->belongsTo(Period::class);
    }

    public function members()
    {
        return $this->hasMany(Member::class);
    }

    public function workPrograms()
    {
        return $this->belongsToMany(WorkProgram::class, 'work_program_divisions');
    }

    public function scopeByPeriod($query, $periodId)
    {
        return $query->where('period_id', $periodId);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function getActiveMembers()
    {
        return $this->members()->where('status', 'active')->get();
    }

    public function getKetuaBidang()
    {
        return $this->members()->where('role', 'ketua_bidang')->where('status', 'active')->first();
    }
}

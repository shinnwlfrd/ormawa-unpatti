<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Period extends Model
{
    protected $fillable = [
        'organization_id',
        'name',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function divisions()
    {
        return $this->hasMany(Division::class);
    }

    public function members()
    {
        return $this->hasMany(Member::class);
    }

    public function workPrograms()
    {
        return $this->hasMany(WorkProgram::class);
    }

    public function isReadOnly(): bool
    {
        return $this->end_date->lt(Carbon::now());
    }

    public function isActive(): bool
    {
        return $this->is_active;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByOrganization($query, $organizationId)
    {
        return $query->where('organization_id', $organizationId);
    }
}

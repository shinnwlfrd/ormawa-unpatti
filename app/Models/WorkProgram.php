<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkProgram extends Model
{
    protected $fillable = [
        'organization_id',
        'period_id',
        'program_type',
        'title',
        'year',
    ];

    protected $casts = [
        'year' => 'integer',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function period()
    {
        return $this->belongsTo(Period::class);
    }

    public function divisions()
    {
        return $this->belongsToMany(Division::class, 'work_program_divisions');
    }

    public function priorityPrograms()
    {
        return $this->hasMany(PriorityProgram::class);
    }

    public function activityMatrices()
    {
        return $this->hasMany(ActivityMatrix::class);
    }

    public function budgetDetails()
    {
        return $this->hasMany(BudgetDetail::class);
    }

    public function getTotalBudgetAttribute(): float
    {
        return $this->budgetDetails()->sum('total_cost');
    }

    public function getProgramTypeLabelAttribute(): string
    {
        return $this->program_type === 'general' ? 'Program Umum' : 'Program Divisi';
    }
}

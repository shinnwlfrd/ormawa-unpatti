<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityMatrix extends Model
{
    protected $fillable = [
        'work_program_id',
        'program_name',
        'activity_name',
        'achievement_indicator',
        'achievement_target',
        'implementation_time',
        'budget',
        'order',
    ];

    protected $casts = [
        'budget' => 'decimal:2',
        'order' => 'integer',
    ];

    public function workProgram()
    {
        return $this->belongsTo(WorkProgram::class);
    }

    public function getFormattedBudgetAttribute(): string
    {
        return 'Rp ' . number_format($this->budget, 0, ',', '.');
    }
}

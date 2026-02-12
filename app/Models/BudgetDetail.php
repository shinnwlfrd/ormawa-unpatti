<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BudgetDetail extends Model
{
    protected $fillable = [
        'work_program_id',
        'activity_description',
        'volume',
        'unit',
        'total_cost',
        'order',
    ];

    protected $casts = [
        'volume' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'order' => 'integer',
    ];

    public function workProgram()
    {
        return $this->belongsTo(WorkProgram::class);
    }

    public function getFormattedCostAttribute(): string
    {
        return 'Rp ' . number_format($this->total_cost, 0, ',', '.');
    }
}

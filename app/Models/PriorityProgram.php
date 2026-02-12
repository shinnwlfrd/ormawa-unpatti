<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriorityProgram extends Model
{
    protected $fillable = [
        'work_program_id',
        'program_name',
        'target_description',
        'implementation_time',
        'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    public function workProgram()
    {
        return $this->belongsTo(WorkProgram::class);
    }
}

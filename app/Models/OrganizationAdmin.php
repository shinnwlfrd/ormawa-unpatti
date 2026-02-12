<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationAdmin extends Model
{
    protected $fillable = [
        'organization_id',
        'sso_email',
        'sso_name',
        'is_active',
        'assigned_at',
        'assigned_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'assigned_at' => 'datetime',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function assignedByUser()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

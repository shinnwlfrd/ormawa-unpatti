<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'sso_id',
        'email',
        'name',
        'nim',
        'mobile',
        'photo_url',
        'raw_data',
    ];

    protected $casts = [
        'raw_data' => 'array',
    ];

    public function members()
    {
        return $this->hasMany(Member::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function getPhotoAttribute()
    {
        return $this->photo_url ?: null;
    }

    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->name);
        $initials = strtoupper(substr($words[0], 0, 1));
        if (isset($words[1])) {
            $initials .= strtoupper(substr($words[1], 0, 1));
        }

        return $initials;
    }

    public function isSuperAdmin(): bool
    {
        return in_array($this->email, config('superadmin.emails', []));
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Organization extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'logo',
        'category',
        'faculty',
        'description',
        'email',
        'phone',
        'is_active',
    ];

    protected $casts = [
        'email' => 'array',
        'phone' => 'array',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($organization) {
            if (empty($organization->slug)) {
                $organization->slug = Str::slug($organization->name);
                $count = static::withTrashed()->where('slug', 'like', $organization->slug . '%')->count();
                if ($count > 0) {
                    $organization->slug .= '-' . ($count + 1);
                }
            }
        });
    }

    // Relationships
    public function admins()
    {
        return $this->hasMany(OrganizationAdmin::class);
    }

    public function periods()
    {
        return $this->hasMany(Period::class);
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

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByFaculty($query, $faculty)
    {
        return $query->where('faculty', $faculty);
    }

    // Accessors
    public function getLogoUrlAttribute(): ?string
    {
        if ($this->logo) {
            return asset('storage/' . $this->logo);
        }
        return asset('images/default-logo.png');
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

    // Methods
    public function getCurrentPeriod()
    {
        return $this->periods()->where('is_active', true)->first();
    }

    public function getActiveMembersCount($periodId = null): int
    {
        $query = $this->members()->where('status', 'active');
        if ($periodId) {
            $query->where('period_id', $periodId);
        }
        return $query->count();
    }

    public function getCategoryBadgeColorAttribute(): string
    {
        return match ($this->category) {
            'BEM' => 'bg-blue-100 text-blue-800',
            'HIMA' => 'bg-green-100 text-green-800',
            'UKM' => 'bg-purple-100 text-purple-800',
            'DPM' => 'bg-cyan-100 text-cyan-800',
            'MPM' => 'bg-teal-100 text-teal-800',
            'BPM' => 'bg-sky-100 text-sky-800',
            'SEMA' => 'bg-indigo-100 text-indigo-800',
            'DEMA' => 'bg-violet-100 text-violet-800',
            'FORKOMAWA' => 'bg-amber-100 text-amber-800',
            'ORMAWA' => 'bg-yellow-100 text-yellow-800',
            'KOMUNITAS' => 'bg-pink-100 text-pink-800',
            'LAINNYA' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}

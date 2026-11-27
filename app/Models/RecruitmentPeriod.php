<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class RecruitmentPeriod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'semester',
        'academic_year',
        'registration_start',
        'registration_end',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'registration_start' => 'date',
            'registration_end' => 'date',
        ];
    }

    public function quotas(): HasMany
    {
        return $this->hasMany(Quota::class);
    }

    public function getTotalApprovedQuotaAttribute(): int
    {
        return (int) $this->quotas->sum('approved_count');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}

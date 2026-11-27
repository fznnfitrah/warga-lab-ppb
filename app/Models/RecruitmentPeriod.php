<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;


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

    public function assessment(): HasOne
    {
        return $this->hasOne(Assessment::class);
    }

    // Di dalam class RecruitmentPeriod
    public function testSchedules(): HasMany
    {
        return $this->hasMany(TestSchedule::class)->orderBy('scheduled_at');
    }

    // Di dalam class Application
    public function classAssignments(): HasMany
    {
        return $this->hasMany(ClassAssignment::class);
    }

    // Di dalam class RecruitmentPeriod
    public function teachingClasses(): HasMany
    {
        return $this->hasMany(TeachingClass::class)->orderBy('day_of_week')->orderBy('start_time');
    }
}

<?php

namespace App\Models;

use App\Enums\RecruitmentPeriodStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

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
            'status' => RecruitmentPeriodStatus::class,
        ];
    }

    public function quotas(): HasMany
    {
        return $this->hasMany(Quota::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function testSchedules(): HasMany
    {
        return $this->hasMany(TestSchedule::class)->orderBy('scheduled_at');
    }

    public function teachingClasses(): HasMany
    {
        return $this->hasMany(TeachingClass::class)->orderBy('day_of_week')->orderBy('start_time');
    }

    public function assessments(): HasManyThrough
    {
        return $this->hasManyThrough(Assessment::class, Application::class);
    }

    public function classAssignments(): HasManyThrough
    {
        return $this->hasManyThrough(ClassAssignment::class, TeachingClass::class);
    }

    public function getTotalApprovedQuotaAttribute(): int
    {
        return (int) $this->quotas->sum('approved_count');
    }
}

<?php

namespace App\Models;

use App\Enums\ClassAssignmentStatus;
use App\Enums\DayOfWeek;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TeachingClass extends Model
{
    use HasFactory;

    protected $fillable = [
        'recruitment_period_id',
        'course_name',
        'class_code',
        'day_of_week',
        'start_time',
        'end_time',
        'room',
        'assistant_quota',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week' => DayOfWeek::class,
            'assistant_quota' => 'integer',
        ];
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(RecruitmentPeriod::class, 'recruitment_period_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(ClassAssignment::class);
    }

    public function activeAssignments(): HasMany
    {
        return $this->hasMany(ClassAssignment::class)
            ->where('status', ClassAssignmentStatus::Selected->value);
    }
}

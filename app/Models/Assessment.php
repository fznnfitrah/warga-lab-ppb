<?php

namespace App\Models;

use App\Enums\AcceptanceConfirmation;
use App\Enums\AssessmentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'attended_all_tests',
        'technical_score',
        'teaching_score',
        'interview_score',
        'final_score',
        'final_status',
        'acceptance_confirmation',
        'confirmed_at',
        'evaluator_notes',
    ];

    protected function casts(): array
    {
        return [
            'attended_all_tests' => 'boolean',
            'technical_score' => 'decimal:2',
            'teaching_score' => 'decimal:2',
            'interview_score' => 'decimal:2',
            'final_score' => 'decimal:2',
            'final_status' => AssessmentStatus::class,
            'acceptance_confirmation' => AcceptanceConfirmation::class,
            'confirmed_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}

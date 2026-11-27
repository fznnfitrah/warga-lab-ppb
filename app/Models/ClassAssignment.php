<?php

namespace App\Models;

use App\Enums\ClassAssignmentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'teaching_class_id',
        'application_id',
        'status',
        'assigned_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => ClassAssignmentStatus::class,
            'assigned_at' => 'datetime',
        ];
    }

    public function teachingClass(): BelongsTo
    {
        return $this->belongsTo(TeachingClass::class);
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}

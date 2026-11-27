<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quota extends Model
{
    use HasFactory;

    protected $fillable = [
        'recruitment_period_id',
        'label',
        'target_count',
        'approved_count',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'target_count' => 'integer',
            'approved_count' => 'integer',
        ];
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(RecruitmentPeriod::class, 'recruitment_period_id');
    }
}

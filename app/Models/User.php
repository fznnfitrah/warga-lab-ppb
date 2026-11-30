<?php

namespace App\Models;

use App\Enums\AcceptanceConfirmation;
use App\Enums\AdminStatus;
use App\Enums\AssessmentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nim',
        'angkatan',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'angkatan' => 'integer',
        ];
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isStaff(): bool
    {
        return $this->hasRole('koordinator', 'panitia');
    }

    public function isCandidate(): bool
    {
        return $this->hasRole('calon_asisten');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function confirmedClassApplications(): HasMany
    {
        return $this->applications()
            ->where('admin_status', AdminStatus::Passed->value)
            ->whereHas('assessment', fn ($query) => $query
                ->where('final_status', AssessmentStatus::Accepted->value)
                ->where('acceptance_confirmation', AcceptanceConfirmation::Confirmed->value));
    }

    public function confirmedPeriodIds(): Collection
    {
        return $this->confirmedClassApplications()
            ->distinct()
            ->pluck('recruitment_period_id');
    }

    public function hasConfirmedClassAccess(): bool
    {
        return $this->confirmedPeriodIds()->isNotEmpty();
    }
}

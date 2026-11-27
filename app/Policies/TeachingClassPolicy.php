<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\TeachingClass;
use App\Models\User;

class TeachingClassPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff() || $user->isCandidate();
    }

    public function create(User $user): bool
    {
        return $user->isStaff();
    }

    public function select(User $user, TeachingClass $teachingClass, Application $application): bool
    {
        return $user->isCandidate()
            && $application->user_id === $user->id
            && $application->recruitment_period_id === $teachingClass->recruitment_period_id;
    }
}

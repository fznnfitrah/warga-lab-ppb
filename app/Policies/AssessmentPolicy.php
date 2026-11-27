<?php

namespace App\Policies;

use App\Models\Assessment;
use App\Models\User;

class AssessmentPolicy
{
    public function view(User $user, Assessment $assessment): bool
    {
        return $user->isStaff() || $assessment->application->user_id === $user->id;
    }

    public function confirm(User $user, Assessment $assessment): bool
    {
        return $user->isCandidate()
            && $assessment->application->user_id === $user->id;
    }

    public function update(User $user, Assessment $assessment): bool
    {
        return $user->isStaff();
    }
}

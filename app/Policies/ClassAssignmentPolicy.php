<?php

namespace App\Policies;

use App\Models\ClassAssignment;
use App\Models\User;

class ClassAssignmentPolicy
{
    public function cancel(User $user, ClassAssignment $assignment): bool
    {
        return $user->isCandidate()
            && $assignment->application->user_id === $user->id;
    }
}

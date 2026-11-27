<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff() || $user->isCandidate();
    }

    public function view(User $user, Application $application): bool
    {
        return $user->isStaff() || $application->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isCandidate();
    }

    public function verify(User $user, Application $application): bool
    {
        return $user->isStaff();
    }

    public function toggleHardcopy(User $user, Application $application): bool
    {
        return $user->isStaff();
    }

    public function assess(User $user, Application $application): bool
    {
        return $user->isStaff();
    }
}

<?php

namespace App\Policies;

use App\Models\RecruitmentPeriod;
use App\Models\User;

class RecruitmentPeriodPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff();
    }

    public function create(User $user): bool
    {
        return $user->isStaff();
    }

    public function update(User $user, RecruitmentPeriod $period): bool
    {
        return $user->isStaff();
    }
}

<?php

namespace App\Policies;

use App\Models\TestSchedule;
use App\Models\User;

class TestSchedulePolicy
{
    public function create(User $user): bool
    {
        return $user->isStaff();
    }

    public function delete(User $user, TestSchedule $schedule): bool
    {
        return $user->isStaff();
    }
}

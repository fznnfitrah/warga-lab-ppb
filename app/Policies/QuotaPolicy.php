<?php

namespace App\Policies;

use App\Models\Quota;
use App\Models\User;

class QuotaPolicy
{
    public function create(User $user): bool
    {
        return $user->isStaff();
    }

    public function update(User $user, Quota $quota): bool
    {
        return $user->isStaff();
    }
}

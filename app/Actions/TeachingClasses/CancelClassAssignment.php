<?php

namespace App\Actions\TeachingClasses;

use App\Enums\ClassAssignmentStatus;
use App\Models\ClassAssignment;

class CancelClassAssignment
{
    public function __invoke(ClassAssignment $assignment): void
    {
        if ($assignment->status === ClassAssignmentStatus::Cancelled) {
            return;
        }

        $assignment->update(['status' => ClassAssignmentStatus::Cancelled]);
    }
}

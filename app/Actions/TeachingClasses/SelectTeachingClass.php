<?php

namespace App\Actions\TeachingClasses;

use App\Enums\AcceptanceConfirmation;
use App\Enums\AdminStatus;
use App\Enums\AssessmentStatus;
use App\Enums\ClassAssignmentStatus;
use App\Exceptions\ClassSelectionException;
use App\Models\Application;
use App\Models\ClassAssignment;
use App\Models\TeachingClass;
use Illuminate\Support\Facades\DB;

class SelectTeachingClass
{
    public function __invoke(Application $application, TeachingClass $teachingClass): ClassAssignment
    {
        $application->loadMissing('assessment');

        if ($application->admin_status !== AdminStatus::Passed) {
            throw ClassSelectionException::ineligible();
        }

        if ($application->recruitment_period_id !== $teachingClass->recruitment_period_id) {
            throw ClassSelectionException::wrongPeriod();
        }

        if (
            ! $application->assessment
            || $application->assessment->final_status !== AssessmentStatus::Accepted
            || $application->assessment->acceptance_confirmation !== AcceptanceConfirmation::Confirmed
        ) {
            throw ClassSelectionException::ineligible();
        }

        return DB::transaction(function () use ($application, $teachingClass) {
            $lockedClass = TeachingClass::lockForUpdate()->findOrFail($teachingClass->id);

            $currentCount = ClassAssignment::where('teaching_class_id', $lockedClass->id)
                ->where('status', ClassAssignmentStatus::Selected->value)
                ->count();

            $alreadySelected = ClassAssignment::where('teaching_class_id', $lockedClass->id)
                ->where('application_id', $application->id)
                ->where('status', ClassAssignmentStatus::Selected->value)
                ->exists();

            if ($alreadySelected) {
                throw ClassSelectionException::alreadySelected();
            }

            if ($currentCount >= $lockedClass->assistant_quota) {
                throw ClassSelectionException::quotaFull();
            }

            $existingAssignments = ClassAssignment::with('teachingClass')
                ->where('application_id', $application->id)
                ->where('status', ClassAssignmentStatus::Selected->value)
                ->get();

            foreach ($existingAssignments as $assignment) {
                $other = $assignment->teachingClass;

                if (
                    $other->recruitment_period_id === $lockedClass->recruitment_period_id
                    && $other->day_of_week === $lockedClass->day_of_week
                    && $other->start_time < $lockedClass->end_time
                    && $other->end_time > $lockedClass->start_time
                ) {
                    throw ClassSelectionException::scheduleConflict(
                        $other->course_name,
                        $other->class_code,
                        $other->day_of_week->value
                    );
                }
            }

            return ClassAssignment::updateOrCreate(
                [
                    'teaching_class_id' => $lockedClass->id,
                    'application_id' => $application->id,
                ],
                [
                    'status' => ClassAssignmentStatus::Selected,
                    'assigned_at' => now(),
                ]
            );
        });
    }
}

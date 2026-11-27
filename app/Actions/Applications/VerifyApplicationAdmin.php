<?php

namespace App\Actions\Applications;

use App\Enums\AcceptanceConfirmation;
use App\Enums\AdminStatus;
use App\Enums\ClassAssignmentStatus;
use App\Models\Application;
use App\Models\ClassAssignment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class VerifyApplicationAdmin
{
    public function __invoke(
        Application $application,
        AdminStatus $status,
        ?string $notes,
        User $actor
    ): void {
        DB::transaction(function () use ($application, $status, $notes, $actor) {
            $isPassed = $status === AdminStatus::Passed;
            $isReviewed = in_array($status, [AdminStatus::Passed, AdminStatus::Failed], true);
            $keepHardcopy = $isPassed && $application->hardcopy_submitted;

            $application->update([
                'admin_status' => $status,
                'admin_notes' => $notes,
                'hardcopy_submitted' => $keepHardcopy,
                'hardcopy_submitted_at' => $keepHardcopy ? $application->hardcopy_submitted_at : null,
                'verified_at' => $isReviewed ? now() : null,
                'verified_by' => $isReviewed ? $actor->id : null,
            ]);

            if (! $isPassed) {
                $application->assessment?->update([
                    'acceptance_confirmation' => AcceptanceConfirmation::Pending,
                    'confirmed_at' => null,
                ]);

                ClassAssignment::where('application_id', $application->id)
                    ->where('status', ClassAssignmentStatus::Selected->value)
                    ->update(['status' => ClassAssignmentStatus::Cancelled->value]);
            }
        });
    }
}

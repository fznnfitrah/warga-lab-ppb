<?php

namespace App\Actions\Selection;

use App\Enums\AcceptanceConfirmation;
use App\Enums\ClassAssignmentStatus;
use App\Models\Assessment;
use App\Models\ClassAssignment;
use Illuminate\Support\Facades\DB;

class ConfirmAcceptance
{
    public function __invoke(Assessment $assessment, AcceptanceConfirmation $confirmation): void
    {
        DB::transaction(function () use ($assessment, $confirmation) {
            $assessment->update([
                'acceptance_confirmation' => $confirmation,
                'confirmed_at' => now(),
            ]);

            if ($confirmation === AcceptanceConfirmation::Declined) {
                ClassAssignment::where('application_id', $assessment->application_id)
                    ->where('status', ClassAssignmentStatus::Selected->value)
                    ->update(['status' => ClassAssignmentStatus::Cancelled->value]);
            }
        });
    }
}

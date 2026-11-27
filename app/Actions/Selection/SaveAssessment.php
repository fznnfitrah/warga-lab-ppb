<?php

namespace App\Actions\Selection;

use App\Enums\AcceptanceConfirmation;
use App\Enums\AssessmentStatus;
use App\Models\Application;
use App\Models\Assessment;

class SaveAssessment
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function __invoke(Application $application, array $data): Assessment
    {
        $status = AssessmentStatus::from($data['final_status']);
        $assessment = Assessment::firstOrNew(['application_id' => $application->id]);
        $wasAccepted = $assessment->exists && $assessment->final_status === AssessmentStatus::Accepted;

        $finalScore = $data['final_score'] ?? null;
        if ($finalScore === null) {
            $finalScore = $this->averageScore($data);
        }

        $assessment->fill([
            'attended_all_tests' => (bool) ($data['attended_all_tests'] ?? false),
            'technical_score' => $data['technical_score'] ?? null,
            'teaching_score' => $data['teaching_score'] ?? null,
            'interview_score' => $data['interview_score'] ?? null,
            'final_score' => $finalScore,
            'final_status' => $status,
            'evaluator_notes' => $data['evaluator_notes'] ?? null,
        ]);

        if ($status !== AssessmentStatus::Accepted || ! $wasAccepted) {
            $assessment->acceptance_confirmation = AcceptanceConfirmation::Pending;
            $assessment->confirmed_at = null;
        }

        $assessment->save();

        return $assessment;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function averageScore(array $data): ?float
    {
        $scores = array_filter([
            $data['technical_score'] ?? null,
            $data['teaching_score'] ?? null,
            $data['interview_score'] ?? null,
        ], fn ($value) => $value !== null);

        if ($scores === []) {
            return null;
        }

        return round(array_sum($scores) / count($scores), 2);
    }
}

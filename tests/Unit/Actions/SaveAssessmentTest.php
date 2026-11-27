<?php

namespace Tests\Unit\Actions;

use App\Actions\Selection\SaveAssessment;
use App\Enums\AcceptanceConfirmation;
use App\Enums\AssessmentStatus;
use App\Models\Application;
use App\Models\RecruitmentPeriod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaveAssessmentTest extends TestCase
{
    use RefreshDatabase;

    private function application(): Application
    {
        return Application::factory()
            ->for(User::factory()->create(['role' => 'calon_asisten']), 'user')
            ->for(RecruitmentPeriod::factory()->open(), 'period')
            ->passed()
            ->create();
    }

    public function test_it_calculates_the_average_when_final_score_is_empty(): void
    {
        $assessment = app(SaveAssessment::class)($this->application(), [
            'technical_score' => 80,
            'teaching_score' => 90,
            'interview_score' => 70,
            'final_status' => AssessmentStatus::Accepted->value,
        ]);

        $this->assertEquals(80.0, (float) $assessment->final_score);
        $this->assertSame(AssessmentStatus::Accepted, $assessment->final_status);
        $this->assertSame(AcceptanceConfirmation::Pending, $assessment->acceptance_confirmation);
    }

    public function test_manual_final_score_overrides_the_average(): void
    {
        $assessment = app(SaveAssessment::class)($this->application(), [
            'technical_score' => 80,
            'teaching_score' => 90,
            'interview_score' => 70,
            'final_score' => 88.5,
            'final_status' => AssessmentStatus::Accepted->value,
        ]);

        $this->assertEquals(88.5, (float) $assessment->final_score);
    }

    public function test_changing_status_away_from_accepted_resets_confirmation(): void
    {
        $application = $this->application();
        $action = app(SaveAssessment::class);

        $assessment = $action($application, [
            'final_status' => AssessmentStatus::Accepted->value,
        ]);
        $assessment->update([
            'acceptance_confirmation' => AcceptanceConfirmation::Confirmed,
            'confirmed_at' => now(),
        ]);

        $assessment = $action($application, [
            'final_status' => AssessmentStatus::Rejected->value,
        ]);

        $this->assertSame(AcceptanceConfirmation::Pending, $assessment->acceptance_confirmation);
        $this->assertNull($assessment->confirmed_at);
    }
}

<?php

namespace Tests\Feature;

use App\Enums\AcceptanceConfirmation;
use App\Enums\AssessmentStatus;
use App\Enums\ClassAssignmentStatus;
use App\Models\Application;
use App\Models\Assessment;
use App\Models\ClassAssignment;
use App\Models\RecruitmentPeriod;
use App\Models\TeachingClass;
use App\Models\TestSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SelectionTest extends TestCase
{
    use RefreshDatabase;

    private function candidate(): User
    {
        return User::factory()->create(['role' => 'calon_asisten']);
    }

    private function staff(): User
    {
        return User::factory()->create(['role' => 'panitia']);
    }

    private function application(RecruitmentPeriod $period, ?User $candidate = null): Application
    {
        return Application::factory()
            ->for($candidate ?? $this->candidate(), 'user')
            ->for($period, 'period')
            ->passed()
            ->create();
    }

    public function test_staff_can_create_test_schedule(): void
    {
        $period = RecruitmentPeriod::factory()->open()->create();

        $this->actingAs($this->staff())->post('/test-schedules', [
            'recruitment_period_id' => $period->id,
            'title' => 'Microteaching',
            'scheduled_at' => '2026-12-01 09:00:00',
            'location' => 'Lab 1',
        ])->assertSessionHasNoErrors();

        $this->assertSame(1, TestSchedule::count());
    }

    public function test_assessment_calculates_average_and_candidate_can_confirm(): void
    {
        $staff = $this->staff();
        $period = RecruitmentPeriod::factory()->open()->create();
        $candidate = $this->candidate();
        $application = $this->application($period, $candidate);

        $this->actingAs($staff)->put("/applications/{$application->id}/assessment", [
            'attended_all_tests' => 1,
            'technical_score' => 80,
            'teaching_score' => 90,
            'interview_score' => 70,
            'final_status' => AssessmentStatus::Accepted->value,
            'evaluator_notes' => 'Baik',
        ])->assertSessionHasNoErrors();

        $assessment = Assessment::where('application_id', $application->id)->firstOrFail();
        $this->assertEquals(80.0, (float) $assessment->final_score);
        $this->assertSame(AssessmentStatus::Accepted, $assessment->final_status);
        $this->assertSame(AcceptanceConfirmation::Pending, $assessment->acceptance_confirmation);

        $this->actingAs($candidate)->post("/assessments/{$assessment->id}/confirm", [
            'acceptance_confirmation' => AcceptanceConfirmation::Confirmed->value,
        ])->assertSessionHasNoErrors();

        $this->assertSame(AcceptanceConfirmation::Confirmed, $assessment->fresh()->acceptance_confirmation);
        $this->assertNotNull($assessment->fresh()->confirmed_at);
    }

    public function test_other_candidate_cannot_confirm_someone_elses_assessment(): void
    {
        $period = RecruitmentPeriod::factory()->open()->create();
        $application = $this->application($period);
        $assessment = Assessment::factory()->for($application)->confirmed()->create();

        $this->actingAs($this->candidate())->post("/assessments/{$assessment->id}/confirm", [
            'acceptance_confirmation' => AcceptanceConfirmation::Declined->value,
        ])->assertForbidden();
    }

    public function test_assessment_requires_passed_admin_status(): void
    {
        $application = Application::factory()
            ->for($this->candidate(), 'user')
            ->for(RecruitmentPeriod::factory()->open(), 'period')
            ->create();

        $this->actingAs($this->staff())->put("/applications/{$application->id}/assessment", [
            'final_status' => AssessmentStatus::Accepted->value,
        ])->assertSessionHasErrors('assessment');

        $this->assertSame(0, Assessment::count());
    }

    public function test_declining_acceptance_releases_class_slot(): void
    {
        $period = RecruitmentPeriod::factory()->open()->create();
        $candidate = $this->candidate();
        $application = $this->application($period, $candidate);
        $assessment = Assessment::factory()->for($application)->confirmed()->create();
        $class = TeachingClass::factory()->for($period, 'period')->create();
        $assignment = ClassAssignment::factory()->for($class)->for($application)->create();

        $this->actingAs($candidate)->post("/assessments/{$assessment->id}/confirm", [
            'acceptance_confirmation' => AcceptanceConfirmation::Declined->value,
        ])->assertSessionHasNoErrors();

        $this->assertSame(ClassAssignmentStatus::Cancelled, $assignment->fresh()->status);
        $this->assertSame(0, ClassAssignment::where('status', ClassAssignmentStatus::Selected->value)->count());
    }

    public function test_invalid_assessment_status_is_rejected(): void
    {
        $application = $this->application(RecruitmentPeriod::factory()->open()->create());

        $this->actingAs($this->staff())->put("/applications/{$application->id}/assessment", [
            'final_status' => 'lulus',
        ])->assertSessionHasErrors('final_status');
    }

    public function test_staff_cannot_submit_candidate_confirmation(): void
    {
        $application = $this->application(RecruitmentPeriod::factory()->open()->create());
        $assessment = Assessment::factory()->for($application)->confirmed()->create();

        $this->actingAs($this->staff())->post("/assessments/{$assessment->id}/confirm", [
            'acceptance_confirmation' => AcceptanceConfirmation::Confirmed->value,
        ])->assertForbidden();
    }
}

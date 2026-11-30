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
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeachingClassTest extends TestCase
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

    private function classPayload(RecruitmentPeriod $period, string $code = 'IF-2A'): array
    {
        return [
            'recruitment_period_id' => $period->id,
            'course_name' => 'Struktur Data',
            'class_code' => $code,
            'day_of_week' => 'Senin',
            'start_time' => '08:00',
            'end_time' => '10:00',
            'room' => 'Lab 1',
            'assistant_quota' => 1,
        ];
    }

    public function test_candidate_without_confirmed_class_access_sees_no_classes_or_menu_link(): void
    {
        $period = RecruitmentPeriod::factory()->open()->create();
        $candidate = $this->candidate();
        $application = $this->application($period, $candidate);
        Assessment::factory()->for($application)->accepted()->create();
        TeachingClass::factory()->for($period, 'period')->create(['class_code' => 'IF-UNCONFIRMED']);

        $this->actingAs($candidate)
            ->get('/classes')
            ->assertOk()
            ->assertViewHas('periods', fn ($periods) => $periods->isEmpty())
            ->assertViewHas('confirmedApplications', fn ($applications) => $applications->isEmpty())
            ->assertViewHas('myAssignments', fn ($assignments) => $assignments->isEmpty())
            ->assertDontSee(route('classes.index'))
            ->assertDontSee('IF-UNCONFIRMED');
    }

    public function test_candidate_sees_only_classes_and_assignments_from_confirmed_eligible_periods(): void
    {
        $candidate = $this->candidate();
        $firstPeriod = RecruitmentPeriod::factory()->open()->create();
        $secondPeriod = RecruitmentPeriod::factory()->open()->create();
        $pendingConfirmationPeriod = RecruitmentPeriod::factory()->open()->create();
        $unpassedPeriod = RecruitmentPeriod::factory()->open()->create();
        $notAppliedPeriod = RecruitmentPeriod::factory()->open()->create();

        $firstApplication = $this->application($firstPeriod, $candidate);
        $secondApplication = $this->application($secondPeriod, $candidate);
        Assessment::factory()->for($firstApplication)->confirmed()->create();
        Assessment::factory()->for($secondApplication)->confirmed()->create();

        $pendingConfirmationApplication = $this->application($pendingConfirmationPeriod, $candidate);
        Assessment::factory()->for($pendingConfirmationApplication)->accepted()->create();

        $unpassedApplication = Application::factory()
            ->for($candidate, 'user')
            ->for($unpassedPeriod, 'period')
            ->create();
        Assessment::factory()->for($unpassedApplication)->confirmed()->create();

        $firstClass = TeachingClass::factory()->for($firstPeriod, 'period')->create([
            'class_code' => 'IF-ELIGIBLE-1',
        ]);
        $secondClass = TeachingClass::factory()->for($secondPeriod, 'period')->create([
            'class_code' => 'IF-ELIGIBLE-2',
        ]);
        TeachingClass::factory()->for($pendingConfirmationPeriod, 'period')->create([
            'class_code' => 'IF-PENDING-CONFIRMATION',
        ]);
        TeachingClass::factory()->for($unpassedPeriod, 'period')->create([
            'class_code' => 'IF-UNPASSED',
        ]);
        TeachingClass::factory()->for($notAppliedPeriod, 'period')->create([
            'class_code' => 'IF-NOT-APPLIED',
        ]);
        $firstAssignment = ClassAssignment::factory()->for($firstClass)->for($firstApplication)->create();
        $secondAssignment = ClassAssignment::factory()->for($secondClass)->for($secondApplication)->create();
        ClassAssignment::factory()
            ->for($firstClass)
            ->for($pendingConfirmationApplication)
            ->create();

        $this->actingAs($candidate)
            ->get('/classes')
            ->assertOk()
            ->assertViewHas('periods', function ($periods) use ($firstPeriod, $secondPeriod): bool {
                $periodIds = $periods->pluck('id')->sort()->values()->all();
                $expectedPeriodIds = collect([$firstPeriod->id, $secondPeriod->id])->sort()->values()->all();

                return $periodIds === $expectedPeriodIds;
            })
            ->assertViewHas('confirmedApplications', function ($applications) use ($firstApplication, $secondApplication): bool {
                $applicationIds = $applications->modelKeys();
                sort($applicationIds);
                $expectedApplicationIds = [$firstApplication->id, $secondApplication->id];
                sort($expectedApplicationIds);

                return $applicationIds === $expectedApplicationIds;
            })
            ->assertViewHas('myAssignments', function ($assignments) use ($firstAssignment, $secondAssignment): bool {
                $assignmentIds = $assignments->modelKeys();
                sort($assignmentIds);
                $expectedAssignmentIds = [$firstAssignment->id, $secondAssignment->id];
                sort($expectedAssignmentIds);

                return $assignmentIds === $expectedAssignmentIds;
            })
            ->assertSee(route('classes.index'))
            ->assertSee('IF-ELIGIBLE-1')
            ->assertSee('IF-ELIGIBLE-2')
            ->assertDontSee('IF-PENDING-CONFIRMATION')
            ->assertDontSee('IF-UNPASSED')
            ->assertDontSee('IF-NOT-APPLIED');
    }

    public function test_staff_can_create_class_and_duplicate_code_is_rejected_per_period(): void
    {
        $period = RecruitmentPeriod::factory()->open()->create();
        $otherPeriod = RecruitmentPeriod::factory()->open()->create();
        $staff = $this->staff();

        $this->actingAs($staff)->post('/classes', $this->classPayload($period))->assertSessionHasNoErrors();
        $this->assertSame(1, TeachingClass::count());

        $this->actingAs($staff)->post('/classes', $this->classPayload($period, 'IF-2A'))
            ->assertSessionHasErrors('class_code');

        $this->actingAs($staff)->post('/classes', $this->classPayload($otherPeriod, 'IF-2A'))
            ->assertSessionHasNoErrors();
        $this->assertSame(2, TeachingClass::count());
    }

    public function test_candidate_must_be_accepted_and_confirmed_before_selecting_class(): void
    {
        $period = RecruitmentPeriod::factory()->open()->create();
        $candidate = $this->candidate();
        $application = $this->application($period, $candidate);
        $class = TeachingClass::factory()->for($period, 'period')->create(['assistant_quota' => 1]);
        $assessment = Assessment::factory()->for($application)->accepted()->create();

        $this->actingAs($candidate)->post("/classes/{$class->id}/select", [
            'application_id' => $application->id,
        ])->assertSessionHasErrors('class');

        $assessment->update([
            'acceptance_confirmation' => AcceptanceConfirmation::Confirmed,
            'confirmed_at' => now(),
        ]);

        $this->actingAs($candidate)->post("/classes/{$class->id}/select", [
            'application_id' => $application->id,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('class_assignments', [
            'application_id' => $application->id,
            'teaching_class_id' => $class->id,
            'status' => ClassAssignmentStatus::Selected->value,
        ]);
    }

    public function test_quota_duplicate_selection_and_cancel_are_enforced(): void
    {
        $period = RecruitmentPeriod::factory()->open()->create();
        $candidate = $this->candidate();
        $otherCandidate = $this->candidate();
        $application = $this->application($period, $candidate);
        Assessment::factory()->for($application)->confirmed()->create();
        $class = TeachingClass::factory()->for($period, 'period')->create(['assistant_quota' => 1]);

        $this->actingAs($candidate)->post("/classes/{$class->id}/select", [
            'application_id' => $application->id,
        ])->assertSessionHasNoErrors();

        $assignment = ClassAssignment::where('application_id', $application->id)->firstOrFail();

        $this->actingAs($candidate)->post("/classes/{$class->id}/select", [
            'application_id' => $application->id,
        ])->assertSessionHasErrors('class');

        $otherApplication = $this->application($period, $otherCandidate);
        Assessment::factory()->for($otherApplication)->confirmed()->create();

        $this->actingAs($otherCandidate)->post("/classes/{$class->id}/select", [
            'application_id' => $otherApplication->id,
        ])->assertSessionHasErrors('class');

        $this->actingAs($candidate)->patch("/class-assignments/{$assignment->id}/cancel")
            ->assertSessionHasNoErrors();

        $this->assertSame(ClassAssignmentStatus::Cancelled, $assignment->fresh()->status);

        $this->actingAs($otherCandidate)->post("/classes/{$class->id}/select", [
            'application_id' => $otherApplication->id,
        ])->assertSessionHasNoErrors();
    }

    public function test_schedule_conflicts_and_cross_period_selection_are_rejected(): void
    {
        $period = RecruitmentPeriod::factory()->open()->create();
        $candidate = $this->candidate();
        $application = $this->application($period, $candidate);
        Assessment::factory()->for($application)->confirmed()->create();

        $first = TeachingClass::factory()->for($period, 'period')->create([
            'class_code' => 'IF-2A',
            'day_of_week' => 'Senin',
            'start_time' => '08:00',
            'end_time' => '10:00',
        ]);
        $conflict = TeachingClass::factory()->for($period, 'period')->create([
            'class_code' => 'IF-2B',
            'day_of_week' => 'Senin',
            'start_time' => '09:00',
            'end_time' => '11:00',
        ]);

        $this->actingAs($candidate)->post("/classes/{$first->id}/select", [
            'application_id' => $application->id,
        ])->assertSessionHasNoErrors();

        $this->actingAs($candidate)->post("/classes/{$conflict->id}/select", [
            'application_id' => $application->id,
        ])->assertSessionHasErrors('class');

        $otherPeriod = RecruitmentPeriod::factory()->open()->create();
        $otherClass = TeachingClass::factory()->for($otherPeriod, 'period')->create(['class_code' => 'SI-1A']);

        $this->actingAs($candidate)->post("/classes/{$otherClass->id}/select", [
            'application_id' => $application->id,
        ])->assertForbidden();
    }

    public function test_candidate_cannot_cancel_someone_elses_assignment(): void
    {
        $period = RecruitmentPeriod::factory()->open()->create();
        $owner = $this->candidate();
        $application = $this->application($period, $owner);
        $class = TeachingClass::factory()->for($period, 'period')->create();
        $assignment = ClassAssignment::factory()->for($class)->for($application)->create();

        $this->actingAs($this->candidate())
            ->patch("/class-assignments/{$assignment->id}/cancel")
            ->assertForbidden();
    }

    public function test_assessment_outcome_must_be_accepted(): void
    {
        $period = RecruitmentPeriod::factory()->open()->create();
        $candidate = $this->candidate();
        $application = $this->application($period, $candidate);
        Assessment::factory()->for($application)->create([
            'final_status' => AssessmentStatus::Rejected,
            'acceptance_confirmation' => AcceptanceConfirmation::Confirmed,
        ]);
        $class = TeachingClass::factory()->for($period, 'period')->create();

        $this->actingAs($candidate)->post("/classes/{$class->id}/select", [
            'application_id' => $application->id,
        ])->assertSessionHasErrors('class');
    }
}

<?php

namespace Tests\Feature;

use App\Enums\AcceptanceConfirmation;
use App\Enums\AdminStatus;
use App\Enums\ClassAssignmentStatus;
use App\Models\Application;
use App\Models\Assessment;
use App\Models\ClassAssignment;
use App\Models\RecruitmentPeriod;
use App\Models\TeachingClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    private function candidate(array $attributes = []): User
    {
        return User::factory()->create(array_merge(['role' => 'calon_asisten'], $attributes));
    }

    private function staff(): User
    {
        return User::factory()->create(['role' => 'panitia']);
    }

    private function applicationPayload(RecruitmentPeriod $period, string $nim = '240411100001'): array
    {
        return [
            'recruitment_period_id' => $period->id,
            'nim' => $nim,
            'angkatan' => 2024,
            'phone' => '08123',
            'portfolio_or_link' => 'https://example.com/portfolio',
            'motivation' => 'Ingin belajar.',
        ];
    }

    public function test_candidate_can_submit_application_to_open_period(): void
    {
        $period = RecruitmentPeriod::factory()->open()->create();
        $candidate = $this->candidate();

        $this->actingAs($candidate)
            ->post('/applications', $this->applicationPayload($period))
            ->assertSessionHasNoErrors();

        $application = Application::firstOrFail();
        $this->assertSame($candidate->id, $application->user_id);
        $this->assertSame(AdminStatus::Pending, $application->admin_status);
    }

    public function test_nim_must_be_unique_within_a_period_but_not_across_periods(): void
    {
        $period = RecruitmentPeriod::factory()->open()->create();
        $otherPeriod = RecruitmentPeriod::factory()->open()->create();
        $candidate = $this->candidate();

        Application::factory()->for($this->candidate(), 'user')->for($period, 'period')->create([
            'nim' => '240411100001',
        ]);

        $this->actingAs($candidate)
            ->post('/applications', $this->applicationPayload($period))
            ->assertSessionHasErrors('nim');

        $this->actingAs($candidate)
            ->post('/applications', $this->applicationPayload($otherPeriod))
            ->assertSessionHasNoErrors();
    }

    public function test_candidate_cannot_apply_to_closed_period(): void
    {
        $period = RecruitmentPeriod::factory()->closed()->create();

        $this->actingAs($this->candidate())
            ->post('/applications', $this->applicationPayload($period))
            ->assertSessionHasErrors('recruitment_period_id');
    }

    public function test_portfolio_must_be_a_valid_url(): void
    {
        $period = RecruitmentPeriod::factory()->open()->create();

        $this->actingAs($this->candidate())
            ->post('/applications', array_merge($this->applicationPayload($period), [
                'portfolio_or_link' => 'bukan-url',
            ]))
            ->assertSessionHasErrors('portfolio_or_link');
    }

    public function test_staff_cannot_submit_an_application(): void
    {
        $period = RecruitmentPeriod::factory()->open()->create();

        $this->actingAs($this->staff())
            ->post('/applications', $this->applicationPayload($period))
            ->assertForbidden();
    }

    public function test_admin_verification_and_hardcopy_flow(): void
    {
        $staff = $this->staff();
        $application = Application::factory()
            ->for($this->candidate(), 'user')
            ->for(RecruitmentPeriod::factory()->open(), 'period')
            ->create(['admin_status' => AdminStatus::Pending]);

        $this->actingAs($staff)
            ->patch("/applications/{$application->id}/hardcopy", ['hardcopy_submitted' => 1])
            ->assertSessionHasErrors('hardcopy');

        $this->actingAs($staff)->patch("/applications/{$application->id}/verify-admin", [
            'admin_status' => AdminStatus::Passed->value,
            'admin_notes' => 'Berkas lengkap',
        ])->assertSessionHasNoErrors();

        $application->refresh();
        $this->assertSame(AdminStatus::Passed, $application->admin_status);
        $this->assertSame($staff->id, $application->verified_by);
        $this->assertNotNull($application->verified_at);

        $this->actingAs($staff)
            ->patch("/applications/{$application->id}/hardcopy", ['hardcopy_submitted' => 1])
            ->assertSessionHasNoErrors();

        $this->assertTrue($application->fresh()->hardcopy_submitted);

        $this->actingAs($staff)->patch("/applications/{$application->id}/verify-admin", [
            'admin_status' => AdminStatus::Failed->value,
        ])->assertSessionHasNoErrors();

        $application->refresh();
        $this->assertFalse($application->hardcopy_submitted);
        $this->assertNull($application->hardcopy_submitted_at);
    }

    public function test_any_non_passed_status_resets_confirmation_and_cancels_class(): void
    {
        $staff = $this->staff();
        $period = RecruitmentPeriod::factory()->open()->create();
        $application = Application::factory()->for($this->candidate(), 'user')->for($period, 'period')->passed()->create();
        $assessment = Assessment::factory()->for($application)->confirmed()->create();
        $class = TeachingClass::factory()->for($period, 'period')->create();
        $assignment = ClassAssignment::factory()->for($class)->for($application)->create();

        $this->actingAs($staff)->patch("/applications/{$application->id}/verify-admin", [
            'admin_status' => AdminStatus::Pending->value,
        ])->assertSessionHasNoErrors();

        $this->assertSame(AcceptanceConfirmation::Pending, $assessment->fresh()->acceptance_confirmation);
        $this->assertNull($assessment->fresh()->confirmed_at);
        $this->assertSame(ClassAssignmentStatus::Cancelled, $assignment->fresh()->status);
        $this->assertNull($application->fresh()->verified_at);
        $this->assertNull($application->fresh()->verified_by);
    }

    public function test_candidate_cannot_verify_application(): void
    {
        $application = Application::factory()
            ->for($this->candidate(), 'user')
            ->for(RecruitmentPeriod::factory()->open(), 'period')
            ->create();

        $this->actingAs($this->candidate())
            ->patch("/applications/{$application->id}/verify-admin", ['admin_status' => 'passed'])
            ->assertForbidden();
    }
}

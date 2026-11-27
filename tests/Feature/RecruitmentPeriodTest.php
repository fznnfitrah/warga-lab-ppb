<?php

namespace Tests\Feature;

use App\Enums\RecruitmentPeriodStatus;
use App\Models\RecruitmentPeriod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecruitmentPeriodTest extends TestCase
{
    use RefreshDatabase;

    private function staff(): User
    {
        return User::factory()->create(['role' => 'koordinator']);
    }

    public function test_staff_can_create_period_and_update_status(): void
    {
        $staff = $this->staff();

        $this->actingAs($staff)->post('/periods', [
            'name' => 'Rekrutmen Ganjil',
            'semester' => 'Ganjil',
            'academic_year' => '2026/2027',
            'status' => RecruitmentPeriodStatus::Draft->value,
        ])->assertSessionHasNoErrors();

        $period = RecruitmentPeriod::firstOrFail();
        $this->assertSame(RecruitmentPeriodStatus::Draft, $period->status);

        $this->actingAs($staff)->patch("/periods/{$period->id}/status", [
            'status' => RecruitmentPeriodStatus::Open->value,
        ])->assertSessionHasNoErrors();

        $this->assertSame(RecruitmentPeriodStatus::Open, $period->fresh()->status);
    }

    public function test_period_end_date_must_not_be_before_start_date(): void
    {
        $this->actingAs($this->staff())->post('/periods', [
            'name' => 'Periode Salah',
            'status' => RecruitmentPeriodStatus::Draft->value,
            'registration_start' => '2026-12-10',
            'registration_end' => '2026-12-01',
        ])->assertSessionHasErrors('registration_end');
    }

    public function test_staff_can_create_and_update_quota(): void
    {
        $staff = $this->staff();
        $period = RecruitmentPeriod::factory()->open()->create();

        $this->actingAs($staff)->post("/periods/{$period->id}/quotas", [
            'label' => 'Praktikum Pemrograman',
            'target_count' => 10,
            'approved_count' => 6,
        ])->assertSessionHasNoErrors();

        $quota = $period->quotas()->firstOrFail();
        $this->assertSame(6, $quota->approved_count);

        $this->actingAs($staff)->patch("/quotas/{$quota->id}", [
            'label' => 'Praktikum Pemrograman',
            'target_count' => 10,
            'approved_count' => 8,
        ])->assertSessionHasNoErrors();

        $this->assertSame(8, $quota->fresh()->approved_count);
        $this->assertSame(8, $period->fresh()->total_approved_quota);
    }

    public function test_invalid_status_is_rejected(): void
    {
        $this->actingAs($this->staff())->post('/periods', [
            'name' => 'Periode',
            'status' => 'active',
        ])->assertSessionHasErrors('status');
    }
}

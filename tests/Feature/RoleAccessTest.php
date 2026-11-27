<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\RecruitmentPeriod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role, array $attributes = []): User
    {
        return User::factory()->create(array_merge(['role' => $role], $attributes));
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/periods')->assertRedirect('/login');
        $this->get('/applications')->assertRedirect('/login');
        $this->get('/selection')->assertRedirect('/login');
        $this->get('/classes')->assertRedirect('/login');
    }

    public function test_staff_can_access_all_module_pages(): void
    {
        RecruitmentPeriod::factory()->open()->create();

        foreach (['koordinator', 'panitia'] as $role) {
            $staff = $this->user($role);

            $this->actingAs($staff)->get('/periods')->assertOk();
            $this->actingAs($staff)->get('/applications')->assertOk();
            $this->actingAs($staff)->get('/selection')->assertOk();
            $this->actingAs($staff)->get('/classes')->assertOk();
        }
    }

    public function test_candidate_cannot_access_staff_only_pages(): void
    {
        $candidate = $this->user('calon_asisten');

        $this->actingAs($candidate)->get('/periods')->assertForbidden();
        $this->actingAs($candidate)->post('/classes', [])->assertForbidden();
        $this->actingAs($candidate)->post('/test-schedules', [])->assertForbidden();
    }

    public function test_unknown_role_cannot_read_any_module_page(): void
    {
        RecruitmentPeriod::factory()->open()->create();
        $unknown = $this->user('unknown_role');

        $this->actingAs($unknown)->get('/applications')->assertForbidden();
        $this->actingAs($unknown)->get('/selection')->assertForbidden();
        $this->actingAs($unknown)->get('/classes')->assertForbidden();
    }

    public function test_candidate_application_page_only_contains_own_application(): void
    {
        $period = RecruitmentPeriod::factory()->open()->create();
        $candidate = $this->user('calon_asisten');
        $other = $this->user('calon_asisten', ['name' => 'Peserta Lain']);

        Application::factory()->for($candidate, 'user')->for($period, 'period')->create();
        Application::factory()->for($other, 'user')->for($period, 'period')->create(['nim' => '999999']);

        $this->actingAs($candidate)
            ->get('/applications')
            ->assertOk()
            ->assertDontSee('Peserta Lain');

        $this->actingAs($this->user('koordinator'))
            ->get('/applications')
            ->assertOk()
            ->assertSee('Peserta Lain');
    }
}

<?php

namespace Database\Factories;

use App\Enums\AcceptanceConfirmation;
use App\Enums\AssessmentStatus;
use App\Models\Application;
use App\Models\Assessment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Assessment>
 */
class AssessmentFactory extends Factory
{
    protected $model = Assessment::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'application_id' => Application::factory(),
            'attended_all_tests' => fake()->boolean(),
            'technical_score' => fake()->randomFloat(2, 50, 100),
            'teaching_score' => fake()->randomFloat(2, 50, 100),
            'interview_score' => fake()->randomFloat(2, 50, 100),
            'final_score' => fake()->randomFloat(2, 50, 100),
            'final_status' => AssessmentStatus::Pending,
            'acceptance_confirmation' => AcceptanceConfirmation::Pending,
            'evaluator_notes' => null,
        ];
    }

    public function accepted(): static
    {
        return $this->state(fn () => ['final_status' => AssessmentStatus::Accepted]);
    }

    public function rejected(): static
    {
        return $this->state(fn () => ['final_status' => AssessmentStatus::Rejected]);
    }

    public function confirmed(): static
    {
        return $this->state(fn () => [
            'final_status' => AssessmentStatus::Accepted,
            'acceptance_confirmation' => AcceptanceConfirmation::Confirmed,
            'confirmed_at' => now(),
        ]);
    }

    public function declined(): static
    {
        return $this->state(fn () => [
            'acceptance_confirmation' => AcceptanceConfirmation::Declined,
            'confirmed_at' => now(),
        ]);
    }
}

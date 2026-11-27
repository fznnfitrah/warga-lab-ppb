<?php

namespace Database\Factories;

use App\Enums\AdminStatus;
use App\Models\Application;
use App\Models\RecruitmentPeriod;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Application>
 */
class ApplicationFactory extends Factory
{
    protected $model = Application::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'recruitment_period_id' => RecruitmentPeriod::factory(),
            'nim' => fake()->unique()->numerify('2404111#####'),
            'angkatan' => fake()->numberBetween(2021, 2025),
            'phone' => fake()->numerify('08##########'),
            'portfolio_or_link' => fake()->url(),
            'motivation' => fake()->sentence(),
            'admin_status' => AdminStatus::Pending,
        ];
    }

    public function passed(): static
    {
        return $this->state(fn () => [
            'admin_status' => AdminStatus::Passed,
            'verified_at' => now(),
        ]);
    }

    public function failed(): static
    {
        return $this->state(fn () => [
            'admin_status' => AdminStatus::Failed,
            'verified_at' => now(),
        ]);
    }
}

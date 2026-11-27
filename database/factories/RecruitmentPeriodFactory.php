<?php

namespace Database\Factories;

use App\Enums\RecruitmentPeriodStatus;
use App\Models\RecruitmentPeriod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RecruitmentPeriod>
 */
class RecruitmentPeriodFactory extends Factory
{
    protected $model = RecruitmentPeriod::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Rekrutmen '.fake()->words(3, true),
            'semester' => fake()->randomElement(['Ganjil', 'Genap']),
            'academic_year' => '2026/2027',
            'registration_start' => now()->subWeek()->toDateString(),
            'registration_end' => now()->addWeek()->toDateString(),
            'status' => RecruitmentPeriodStatus::Draft,
            'notes' => null,
        ];
    }

    public function open(): static
    {
        return $this->state(fn () => ['status' => RecruitmentPeriodStatus::Open]);
    }

    public function closed(): static
    {
        return $this->state(fn () => ['status' => RecruitmentPeriodStatus::Closed]);
    }
}

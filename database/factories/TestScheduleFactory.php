<?php

namespace Database\Factories;

use App\Models\RecruitmentPeriod;
use App\Models\TestSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TestSchedule>
 */
class TestScheduleFactory extends Factory
{
    protected $model = TestSchedule::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'recruitment_period_id' => RecruitmentPeriod::factory(),
            'title' => fake()->randomElement(['Tes Tulis', 'Microteaching', 'Wawancara']),
            'scheduled_at' => now()->addDays(fake()->numberBetween(1, 14)),
            'location' => fake()->randomElement(['Lab 1', 'Lab 2', 'Ruang Rapat']),
            'instructions' => null,
        ];
    }
}

<?php

namespace Database\Factories;

use App\Enums\DayOfWeek;
use App\Models\RecruitmentPeriod;
use App\Models\TeachingClass;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeachingClass>
 */
class TeachingClassFactory extends Factory
{
    protected $model = TeachingClass::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'recruitment_period_id' => RecruitmentPeriod::factory(),
            'course_name' => fake()->randomElement(['Struktur Data', 'Basis Data', 'Jaringan Komputer']),
            'class_code' => fake()->unique()->bothify('IF-##?'),
            'day_of_week' => fake()->randomElement(DayOfWeek::cases()),
            'start_time' => '08:00',
            'end_time' => '10:00',
            'room' => 'Lab '.fake()->numberBetween(1, 5),
            'assistant_quota' => fake()->numberBetween(1, 3),
            'notes' => null,
        ];
    }
}

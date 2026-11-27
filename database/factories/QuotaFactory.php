<?php

namespace Database\Factories;

use App\Models\Quota;
use App\Models\RecruitmentPeriod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Quota>
 */
class QuotaFactory extends Factory
{
    protected $model = Quota::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'recruitment_period_id' => RecruitmentPeriod::factory(),
            'label' => 'Kuota '.fake()->words(2, true),
            'target_count' => fake()->numberBetween(1, 20),
            'approved_count' => fake()->numberBetween(0, 10),
            'notes' => null,
        ];
    }
}

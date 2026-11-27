<?php

namespace Database\Factories;

use App\Enums\ClassAssignmentStatus;
use App\Models\Application;
use App\Models\ClassAssignment;
use App\Models\TeachingClass;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClassAssignment>
 */
class ClassAssignmentFactory extends Factory
{
    protected $model = ClassAssignment::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'teaching_class_id' => TeachingClass::factory(),
            'application_id' => Application::factory(),
            'status' => ClassAssignmentStatus::Selected,
            'assigned_at' => now(),
        ];
    }

    public function cancelled(): static
    {
        return $this->state(fn () => ['status' => ClassAssignmentStatus::Cancelled]);
    }
}

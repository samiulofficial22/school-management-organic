<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Models\Section;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subject>
 */
class SubjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['Math', 'English', 'Bangla', 'Science']),
            'class_id' => optional(SchoolClass::inRandomOrder()->first())->id ?? SchoolClass::factory(),
             'section_id' => optional(Section::inRandomOrder()->first())->id ?? Section::factory(),
            'teacher_id' => optional(Teacher::inRandomOrder()->first())->id ?? Teacher::factory(),
        ];
    }
}

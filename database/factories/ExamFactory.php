<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\SchoolClass;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Exam>
 */
class ExamFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Midterm', 'Final', 'Class Test']),
            'exam_date' => fake()->date(),
           'class_id' => SchoolClass::inRandomOrder()->first()->id,
        ];
    }
}

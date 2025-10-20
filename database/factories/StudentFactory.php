<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\SchoolClass;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
           'user_id' => User::factory(),
            'roll' => fake()->unique()->numberBetween(1000, 9999),
            'class_id' => SchoolClass::inRandomOrder()->first()->id,
            'section' => fake()->randomElement(['A', 'B', 'C']),
            'dob' => fake()->date(),
            'guardian_name' => fake()->name(),
            'guardian_phone' => fake()->phoneNumber(),
        ];
    }
}

<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Teacher;
use App\Models\User;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Teacher>
 */
class TeacherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Teacher::class;
    
    public function definition(): array
    {
        return [
           'user_id' => User::factory(),
            'employee_id' => 'TCH-' . $this->faker->unique()->numerify('####'),
            'subject_speciality' => $this->faker->randomElement(['Math', 'Science', 'English', 'Bangla'])
        ];
    }
}

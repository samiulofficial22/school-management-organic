<?php

namespace Database\Factories;

use App\Models\ParentModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ParentModelFactory extends Factory
{
    protected $model = ParentModel::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->create([
                'name' => $this->faker->name(),
                'email' => $this->faker->unique()->safeEmail(),
                'password' => bcrypt('password'),
                'phone' => $this->faker->phoneNumber(),
            ])->id,
             // Add occupation field for ParentModel
            'occupation' => $this->faker->jobTitle(),  
           'national_id' => $this->faker->numerify('##########'), // 10-digit NID
            'profile_image' => null, // Optional: can add fake image later if needed
        ];
    }
}

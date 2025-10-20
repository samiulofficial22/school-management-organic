<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ParentModel;
use App\Models\Student;

class ParentSeeder extends Seeder
{
    public function run(): void
    {
        // 10 ta parent create
        ParentModel::factory(10)->create()->each(function ($parent) {
            // randomly 1–3 students assign kore dibo
            $students = Student::inRandomOrder()->take(rand(1, 3))->pluck('id');
            $parent->students()->attach($students);
        });
    }
}

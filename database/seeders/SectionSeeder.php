<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Section;
use App\Models\SchoolClass;

class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $Classes = SchoolClass::all();

        foreach ($Classes as $Class) {
            Section::create(['name' => 'A', 'class_id' => $Class->id]);
            Section::create(['name' => 'B', 'class_id' => $Class->id]);
        }
    }
}

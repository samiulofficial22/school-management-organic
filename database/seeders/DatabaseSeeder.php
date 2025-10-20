<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Teacher;
use App\Models\Student;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\SchoolClassSeeder;
use Database\Seeders\ParentSeeder;
use Database\Seeders\SubjectSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ✅ 1. Reset Spatie Permission cache (if used)
        if (class_exists(\Spatie\Permission\PermissionRegistrar::class)) {
            $this->command->call('permission:cache-reset');
        }

        // ✅ 2. Run core seeders in order (roles → users → others)
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            SchoolClassSeeder::class, // Creates classes (1–10)
            ParentSeeder::class,    // Creates parent users if implemented
            SubjectSeeder::class,  // Creates subjects linked to classes and teachers
        ]);

        // ✅ 3. Generate sample teachers & students using factories
        if (class_exists(Teacher::class)) {
            Teacher::factory(10)->create();
        }

        if (class_exists(Student::class)) {
            Student::factory(50)->create();
        }

        // ✅ 4. Optional: show success message in CLI
        $this->command->info('🎉 Database seeding completed successfully!');
    }
}

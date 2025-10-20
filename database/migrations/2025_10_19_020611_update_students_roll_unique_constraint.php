<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
           // পুরনো unique constraint remove
            $table->dropUnique('students_roll_unique');

            // নতুন constraint add (class_id + section + roll)
            $table->unique(['class_id', 'section', 'roll']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique(['class_id', 'section', 'roll']);
            $table->unique('roll');

        });
    }
};

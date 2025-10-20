<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1️⃣ Rename table
        Schema::rename('class_rooms', 'classes');

        // 2️⃣ Rename columns in related tables
        $tables = ['students', 'sections', 'subjects']; // যেসব টেবিলে class_room_id আছে
        foreach ($tables as $table) {
            if (Schema::hasColumn($table, 'class_room_id')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->renameColumn('class_room_id', 'class_id');
                });
            }
        }
    }

    public function down(): void
    {
        // reverse
        Schema::rename('classes', 'class_rooms');

        $tables = ['students', 'sections', 'subjects'];
        foreach ($tables as $table) {
            if (Schema::hasColumn($table, 'class_id')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->renameColumn('class_id', 'class_room_id');
                });
            }
        }
    }
};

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
        Schema::create('student_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained()->onDelete('cascade');
            $table->string('section')->nullable();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->text('remarks')->nullable();
            $table->date('date');
            $table->enum('status', ['present', 'absent', 'late','leave'])->default('present');
            $table->foreignId('taken_by')->nullable()->constrained('users')->onDelete('set null'); // যে teacher attendance নিয়েছে
            $table->timestamps();
            $table->unique(['student_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_attendances');
    }
};

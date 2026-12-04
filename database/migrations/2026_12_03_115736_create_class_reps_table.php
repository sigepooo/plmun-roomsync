<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_reps', function (Blueprint $table) {
            $table->id();
            $table->string('student_number', 30)->unique();
            $table->string('full_name', 120);
            $table->string('section', 50); // e.g. ACT 2A, BSIT 3B
            $table->enum('position', ['Class Representative', 'Assistant Class Rep'])->default('Class Representative');
            $table->string('pin_code', 10); // 4-6 digit verification PIN
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_reps');
    }
};
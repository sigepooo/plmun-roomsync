<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('building_id')->constrained()->onDelete('cascade');
            $table->string('room_number');
            $table->string('room_name');
            $table->integer('floor_level');
            $table->enum('room_type', ['Classroom', 'Computer Lab', 'Admin Office', 'Lecture Hall']);
            $table->integer('capacity')->default(40);
            $table->boolean('has_projector')->default(false);
            $table->integer('pc_count')->default(0);
            $table->enum('status', ['Available', 'Occupied', 'Maintenance'])->default('Available');
            $table->string('current_activity')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
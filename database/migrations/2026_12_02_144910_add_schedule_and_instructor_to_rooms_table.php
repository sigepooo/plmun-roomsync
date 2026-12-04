<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->time('start_time')->nullable()->after('current_activity');
            $table->time('end_time')->nullable()->after('start_time');
            $table->string('instructor_name', 120)->nullable()->after('end_time');
        });

        Schema::table('room_status_logs', function (Blueprint $table) {
            $table->string('schedule_summary', 100)->nullable()->after('activity_note');
            $table->string('instructor_name', 120)->nullable()->after('schedule_summary');
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn(['start_time', 'end_time', 'instructor_name']);
        });

        Schema::table('room_status_logs', function (Blueprint $table) {
            $table->dropColumn(['schedule_summary', 'instructor_name']);
        });
    }
};
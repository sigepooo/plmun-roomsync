<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('room_reservations', function (Blueprint $table) {
            $table->foreignId('class_rep_id')->nullable()->after('room_id')->constrained('class_reps')->nullOnDelete();
            $table->timestamp('checked_in_at')->nullable()->after('remarks');
        });
    }

    public function down(): void
    {
        Schema::table('room_reservations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('class_rep_id');
            $table->dropColumn('checked_in_at');
        });
    }
};
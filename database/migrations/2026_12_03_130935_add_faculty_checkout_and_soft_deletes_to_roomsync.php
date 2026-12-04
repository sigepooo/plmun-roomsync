<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Allow Faculty/Professor position in authorized reservers table
        Schema::table('class_reps', function (Blueprint $table) {$table->string('position', 60)->default('Class Representative')->change();
        });

        // Add early check-out timestamp to reservations
        Schema::table('room_reservations', function (Blueprint $table) {$table->timestamp('checked_out_at')->nullable()->after('checked_in_at');
        });

        // Add soft deletes (for Retrieve / Restore feature) to rooms & buildings
        Schema::table('rooms', function (Blueprint $table) {$table->softDeletes();
        });

        Schema::table('buildings', function (Blueprint $table) {$table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('room_reservations', function (Blueprint $table) {$table->dropColumn('checked_out_at');
        });

        Schema::table('rooms', function (Blueprint $table) {$table->dropSoftDeletes();
        });

        Schema::table('buildings', function (Blueprint $table) {$table->dropSoftDeletes();
        });
    }
};
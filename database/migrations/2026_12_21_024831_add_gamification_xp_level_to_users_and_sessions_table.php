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
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('xp')->default(0)->after('theme_preference');
            $table->unsignedInteger('level')->default(1)->after('xp');
            $table->unsignedInteger('current_streak')->default(0)->after('level');
            $table->unsignedInteger('longest_streak')->default(0)->after('current_streak');
            $table->date('last_workout_date')->nullable()->after('longest_streak');
        });

        Schema::table('workout_sessions', function (Blueprint $table) {
            $table->unsignedInteger('xp_earned')->default(0)->after('total_reps');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'xp',
                'level',
                'current_streak',
                'longest_streak',
                'last_workout_date',
            ]);
        });

        Schema::table('workout_sessions', function (Blueprint $table) {
            $table->dropColumn('xp_earned');
        });
    }
};

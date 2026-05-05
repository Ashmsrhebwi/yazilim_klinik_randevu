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
        Schema::table('available_times', function (Blueprint $table) {
            $table->index(['provider_id', 'date', 'start_time', 'end_time'], 'idx_provider_schedule');
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->index(['user_id', 'status'], 'idx_user_appointments');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('available_times', function (Blueprint $table) {
            $table->dropIndex('idx_provider_schedule');
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->dropIndex('idx_user_appointments');
        });
    }
};

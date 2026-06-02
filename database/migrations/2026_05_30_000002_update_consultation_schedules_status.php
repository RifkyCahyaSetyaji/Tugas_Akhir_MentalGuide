<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // SQLite doesn't support changing enum, so we need to drop and recreate for SQLite
        // For other databases, we can modify the column directly
        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            Schema::table('consultation_schedules', function (Blueprint $table) {
                $table->dropColumn('status');
            });
            Schema::table('consultation_schedules', function (Blueprint $table) {
                $table->enum('status', ['available', 'booked', 'completed', 'cancelled'])->default('available');
            });
        } else {
            Schema::table('consultation_schedules', function (Blueprint $table) {
                $table->enum('status', ['available', 'booked', 'completed', 'cancelled'])->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            Schema::table('consultation_schedules', function (Blueprint $table) {
                $table->dropColumn('status');
            });
            Schema::table('consultation_schedules', function (Blueprint $table) {
                $table->enum('status', ['available', 'booked'])->default('available');
            });
        } else {
            Schema::table('consultation_schedules', function (Blueprint $table) {
                $table->enum('status', ['available', 'booked'])->change();
            });
        }
    }
};

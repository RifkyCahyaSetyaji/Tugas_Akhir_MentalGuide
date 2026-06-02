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
            $table->string('phone_number')->nullable()->after('password');
            $table->string('cv_path')->nullable()->after('phone_number');
            $table->string('ktp_path')->nullable()->after('cv_path');
            $table->string('str_path')->nullable()->after('ktp_path');
            $table->string('sip_path')->nullable()->after('str_path');
            $table->string('npwp_tabungan_path')->nullable()->after('sip_path');
            $table->boolean('is_active')->default(true)->after('npwp_tabungan_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone_number',
                'cv_path',
                'ktp_path',
                'str_path',
                'sip_path',
                'npwp_tabungan_path',
                'is_active'
            ]);
        });
    }
};

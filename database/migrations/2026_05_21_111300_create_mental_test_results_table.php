<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mental_test_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mental_test_id')->constrained('mental_tests')->cascadeOnDelete();
            $table->integer('score'); // 0-100
            $table->string('severity'); // Normal, Ringan, Sedang, Berat, Parah
            $table->json('answers')->nullable(); // store question_id => answer_value pairs
            $table->timestamp('taken_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mental_test_results');
    }
};

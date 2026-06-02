<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mental_test_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mental_test_id')->constrained('mental_tests')->cascadeOnDelete();
            $table->text('question');
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mental_test_questions');
    }
};

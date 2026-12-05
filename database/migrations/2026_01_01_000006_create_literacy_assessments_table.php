<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('literacy_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('session_key', 100)->nullable()->index();
            $table->enum('stage', ['PRE_TEST', 'POST_TEST']);
            $table->unsignedTinyInteger('score_correct');
            $table->unsignedTinyInteger('total_questions');
            $table->unsignedTinyInteger('fomo_bias_score');
            $table->unsignedTinyInteger('compounding_logic_score');
            $table->json('answers_json');
            $table->timestamps();

            $table->index(['user_id', 'stage']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('literacy_assessments');
    }
};

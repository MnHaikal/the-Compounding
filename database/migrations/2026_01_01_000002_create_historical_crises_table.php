<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historical_crises', function (Blueprint $table) {
            $table->id();
            $table->string('crisis_name', 100);
            $table->string('period_year', 20);
            $table->decimal('ihsg_max_drawdown_pct', 5, 2);
            $table->smallInteger('recovery_duration_months');
            $table->text('lesson_learned');
            $table->json('context_data');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historical_crises');
    }
};

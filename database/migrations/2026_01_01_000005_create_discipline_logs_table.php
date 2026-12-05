<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discipline_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('log_date');
            $table->decimal('nominal_invested', 14, 2);
            $table->string('target_asset_class', 50);
            $table->boolean('disciplined_status')->default(true);
            $table->string('emotional_state', 50);
            $table->string('reflection_note', 255)->nullable();
            $table->timestamps();

            $table->index(['user_id', 'log_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discipline_logs');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('saved_blueprints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('blueprint_label', 100)->default('Blueprint Finansial Utama');
            $table->unsignedTinyInteger('profile_age');
            $table->unsignedTinyInteger('burden_category');
            $table->decimal('monthly_budget', 14, 2);
            $table->decimal('target_future_value', 16, 2);
            $table->unsignedTinyInteger('target_horizon_years');
            $table->decimal('allocation_cash_pct', 5, 2);
            $table->decimal('allocation_fixed_pct', 5, 2);
            $table->decimal('allocation_equity_pct', 5, 2);
            $table->boolean('behavioral_contract_signed')->default(false);
            $table->string('contract_signer_name', 120)->nullable();
            $table->timestamp('contract_signed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saved_blueprints');
    }
};

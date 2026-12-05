<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('saved_blueprints', function (Blueprint $table) {
            $table->string('purpose_goal', 30)->default('pensiun')->after('burden_category');
            $table->boolean('has_high_interest_debt')->default(false)->after('purpose_goal');
            $table->boolean('has_starter_emergency')->default(true)->after('has_high_interest_debt');
            $table->decimal('step_up_rate_pct', 4, 2)->default(0)->after('target_horizon_years');
            $table->decimal('expected_return_pct', 4, 2)->nullable()->after('step_up_rate_pct');
            $table->mediumText('contract_signature_data')->nullable()->after('contract_signer_name');
        });
    }

    public function down(): void
    {
        Schema::table('saved_blueprints', function (Blueprint $table) {
            $table->dropColumn([
                'purpose_goal',
                'has_high_interest_debt',
                'has_starter_emergency',
                'step_up_rate_pct',
                'expected_return_pct',
                'contract_signature_data',
            ]);
        });
    }
};

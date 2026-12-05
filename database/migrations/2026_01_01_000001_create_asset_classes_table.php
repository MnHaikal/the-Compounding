<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_classes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 100);
            $table->decimal('historical_return_min', 4, 2);
            $table->decimal('historical_return_max', 4, 2);
            $table->decimal('default_benchmark_cagr', 4, 2);
            $table->string('volatility_level', 20);
            $table->text('description');
            $table->string('historical_basis', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_classes');
    }
};

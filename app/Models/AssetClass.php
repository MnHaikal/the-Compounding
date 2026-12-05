<?php

namespace App\Models;

use App\Enums\VolatilityLevel;
use Illuminate\Database\Eloquent\Model;

class AssetClass extends Model
{
    protected $fillable = [
        'code',
        'name',
        'historical_return_min',
        'historical_return_max',
        'default_benchmark_cagr',
        'volatility_level',
        'description',
        'historical_basis',
    ];

    protected function casts(): array
    {
        return [
            'historical_return_min' => 'float',
            'historical_return_max' => 'float',
            'default_benchmark_cagr' => 'float',
            'volatility_level' => VolatilityLevel::class,
        ];
    }
}

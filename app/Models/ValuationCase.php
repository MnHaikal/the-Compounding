<?php

namespace App\Models;

use App\Enums\ValuationCaseType;
use Illuminate\Database\Eloquent\Model;

class ValuationCase extends Model
{
    protected $fillable = [
        'emiten_symbol',
        'case_type',
        'title',
        'description',
        'fair_value_estimate',
        'market_price_peak',
        'financial_outcome_metrics',
    ];

    protected function casts(): array
    {
        return [
            'case_type' => ValuationCaseType::class,
            'fair_value_estimate' => 'float',
            'market_price_peak' => 'float',
            'financial_outcome_metrics' => 'array',
        ];
    }
}

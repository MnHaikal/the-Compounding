<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoricalCrisis extends Model
{
    protected $fillable = [
        'crisis_name',
        'period_year',
        'ihsg_max_drawdown_pct',
        'recovery_duration_months',
        'lesson_learned',
        'context_data',
    ];

    protected function casts(): array
    {
        return [
            'ihsg_max_drawdown_pct' => 'float',
            'recovery_duration_months' => 'integer',
            'context_data' => 'array',
        ];
    }
}

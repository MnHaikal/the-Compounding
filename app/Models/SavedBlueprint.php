<?php

namespace App\Models;

use App\Enums\BurdenCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavedBlueprint extends Model
{
    protected $fillable = [
        'user_id',
        'blueprint_label',
        'profile_age',
        'burden_category',
        'monthly_budget',
        'target_future_value',
        'target_horizon_years',
        'allocation_cash_pct',
        'allocation_fixed_pct',
        'allocation_equity_pct',
        'behavioral_contract_signed',
        'contract_signer_name',
        'contract_signed_at',
    ];

    protected function casts(): array
    {
        return [
            'profile_age' => 'integer',
            'burden_category' => BurdenCategory::class,
            'monthly_budget' => 'float',
            'target_future_value' => 'float',
            'target_horizon_years' => 'integer',
            'allocation_cash_pct' => 'float',
            'allocation_fixed_pct' => 'float',
            'allocation_equity_pct' => 'float',
            'behavioral_contract_signed' => 'boolean',
            'contract_signed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

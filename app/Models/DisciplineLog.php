<?php

namespace App\Models;

use App\Enums\EmotionalState;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DisciplineLog extends Model
{
    protected $fillable = [
        'user_id',
        'log_date',
        'nominal_invested',
        'target_asset_class',
        'disciplined_status',
        'emotional_state',
        'reflection_note',
    ];

    protected function casts(): array
    {
        return [
            'log_date' => 'date',
            'nominal_invested' => 'float',
            'disciplined_status' => 'boolean',
            'emotional_state' => EmotionalState::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

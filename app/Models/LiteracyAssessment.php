<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LiteracyAssessment extends Model
{
    protected $fillable = [
        'user_id',
        'session_key',
        'stage',
        'score_correct',
        'total_questions',
        'fomo_bias_score',
        'compounding_logic_score',
        'answers_json',
    ];

    protected function casts(): array
    {
        return [
            'score_correct' => 'integer',
            'total_questions' => 'integer',
            'fomo_bias_score' => 'integer',
            'compounding_logic_score' => 'integer',
            'answers_json' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

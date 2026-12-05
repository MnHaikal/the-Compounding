<?php

namespace App\Services;

use App\Enums\EmotionalState;
use App\Models\User;

class DisciplineAnalyticsService
{
    /**
     * Summarize a user's Consistency Habit Tracker & emotional audit logs.
     *
     * @return array<string, mixed>
     */
    public function summarizeForUser(User $user): array
    {
        $logs = $user->disciplineLogs()
            ->orderByDesc('log_date')
            ->orderByDesc('id')
            ->get();

        $totalEntries = $logs->count();
        $disciplinedEntries = $logs->where('disciplined_status', true)->count();
        $complianceRate = $totalEntries > 0 ? round(($disciplinedEntries / $totalEntries) * 100, 1) : 0.0;
        $totalNominal = (float) $logs->sum('nominal_invested');

        $streak = 0;
        foreach ($logs as $log) {
            if ($log->disciplined_status) {
                $streak++;
            } else {
                break;
            }
        }

        $emotionCounts = [];
        foreach (EmotionalState::cases() as $state) {
            $emotionCounts[$state->value] = $logs->filter(
                fn ($log) => $log->emotional_state === $state
            )->count();
        }

        return [
            'total_entries' => $totalEntries,
            'disciplined_entries' => $disciplinedEntries,
            'compliance_rate_pct' => $complianceRate,
            'current_streak' => $streak,
            'total_nominal_invested' => $totalNominal,
            'emotion_counts' => $emotionCounts,
        ];
    }
}

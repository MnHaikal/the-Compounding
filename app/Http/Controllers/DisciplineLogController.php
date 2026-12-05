<?php

namespace App\Http\Controllers;

use App\Enums\EmotionalState;
use App\Http\Requests\StoreDisciplineLogRequest;
use App\Models\DisciplineLog;
use App\Services\DisciplineAnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DisciplineLogController extends Controller
{
    public function __construct(
        private readonly DisciplineAnalyticsService $disciplineService,
    ) {}

    public function store(StoreDisciplineLogRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $log = DisciplineLog::create([
            'user_id' => $request->user()->id,
            'log_date' => $validated['log_date'],
            'nominal_invested' => (float) $validated['nominal_invested'],
            'target_asset_class' => $validated['target_asset_class'],
            'disciplined_status' => (bool) $validated['disciplined_status'],
            'emotional_state' => EmotionalState::from($validated['emotional_state']),
            'reflection_note' => $validated['reflection_note'] ?? null,
        ]);

        return response()->json([
            'message' => 'Catatan kebiasaan & kondisi emosional berhasil disimpan.',
            'log' => [
                'id' => $log->id,
                'log_date' => $log->log_date->format('Y-m-d'),
                'log_date_formatted' => $log->log_date->format('d M Y'),
                'nominal_invested' => $log->nominal_invested,
                'target_asset_class' => $log->target_asset_class,
                'disciplined_status' => $log->disciplined_status,
                'emotional_state' => $log->emotional_state->value,
                'reflection_note' => $log->reflection_note,
            ],
            'summary' => $this->disciplineService->summarizeForUser($request->user()),
        ], 201);
    }

    public function destroy(Request $request, DisciplineLog $disciplineLog): JsonResponse
    {
        Gate::authorize('delete', $disciplineLog);
        $disciplineLog->delete();

        return response()->json([
            'message' => 'Log disiplin berhasil dihapus.',
            'summary' => $this->disciplineService->summarizeForUser($request->user()),
        ]);
    }
}

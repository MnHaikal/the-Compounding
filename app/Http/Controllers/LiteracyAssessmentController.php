<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitLiteracyQuizRequest;
use App\Models\LiteracyAssessment;
use App\Services\LiteracyScoringService;
use Illuminate\Http\JsonResponse;

class LiteracyAssessmentController extends Controller
{
    public function __construct(
        private readonly LiteracyScoringService $literacyService,
    ) {}

    public function submit(SubmitLiteracyQuizRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $result = $this->literacyService->evaluate($validated['answers'], $validated['stage']);
        $user = $request->user();
        $sessionId = $request->session()->getId();

        $assessment = LiteracyAssessment::create([
            'user_id' => $user?->id,
            'session_key' => $user ? null : $sessionId,
            'stage' => $validated['stage'],
            'score_correct' => $result['score_correct'],
            'total_questions' => $result['total_questions'],
            'fomo_bias_score' => $result['fomo_bias_score'],
            'compounding_logic_score' => $result['compounding_logic_score'],
            'answers_json' => $validated['answers'],
        ]);

        return response()->json([
            'message' => 'Evaluasi literasi berhasil dinilai.',
            'assessment' => [
                'id' => $assessment->id,
                'stage' => $assessment->stage,
                'score_correct' => $assessment->score_correct,
                'total_questions' => $assessment->total_questions,
                'fomo_bias_score' => $assessment->fomo_bias_score,
                'compounding_logic_score' => $assessment->compounding_logic_score,
            ],
            'breakdown' => $result['breakdown'],
        ], 201);
    }
}

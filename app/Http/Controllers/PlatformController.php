<?php

namespace App\Http\Controllers;

use App\Enums\BurdenCategory;
use App\Models\AssetClass;
use App\Models\HistoricalCrisis;
use App\Models\LiteracyAssessment;
use App\Models\SavedBlueprint;
use App\Models\ValuationCase;
use App\Services\AssetAllocationService;
use App\Services\CompoundingMathService;
use App\Services\DisciplineAnalyticsService;
use App\Services\LiteracyScoringService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PlatformController extends Controller
{
    public function __construct(
        private readonly AssetAllocationService $allocationService,
        private readonly CompoundingMathService $mathService,
        private readonly LiteracyScoringService $literacyService,
        private readonly DisciplineAnalyticsService $disciplineService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $sessionId = $request->session()->getId();

        $assetClasses = AssetClass::query()->orderBy('default_benchmark_cagr')->get();
        $historicalCrises = HistoricalCrisis::query()->orderBy('period_year')->get();
        $valuationCases = ValuationCase::query()->orderBy('case_type')->orderBy('id')->get();

        $savedBlueprints = $user
            ? $user->savedBlueprints()->latest()->get()
            : collect();

        $disciplineLogs = $user
            ? $user->disciplineLogs()->orderByDesc('log_date')->orderByDesc('id')->limit(24)->get()
            : collect();

        $disciplineSummary = $user
            ? $this->disciplineService->summarizeForUser($user)
            : [
                'total_entries' => 0,
                'disciplined_entries' => 0,
                'compliance_rate_pct' => 0.0,
                'current_streak' => 0,
                'total_nominal_invested' => 0.0,
                'emotion_counts' => [
                    'Tenang' => 0,
                    'Cemas' => 0,
                    'Serakah' => 0,
                    'FOMO' => 0,
                ],
            ];

        $assessmentQuery = LiteracyAssessment::query();
        if ($user) {
            $assessmentQuery->where('user_id', $user->id);
        } else {
            $assessmentQuery->where('session_key', $sessionId);
        }
        $assessments = $assessmentQuery->latest()->get();

        $preTest = $assessments->firstWhere('stage', 'PRE_TEST');
        $postTest = $assessments->firstWhere('stage', 'POST_TEST');

        return view('platform.index', [
            'assetClasses' => $assetClasses,
            'historicalCrises' => $historicalCrises,
            'valuationCases' => $valuationCases,
            'preQuizQuestions' => $this->literacyService->publicQuestions('PRE_TEST'),
            'postQuizQuestions' => $this->literacyService->publicQuestions('POST_TEST'),
            'pojkDisclaimer' => AssetAllocationService::POJK_DISCLAIMER,
            'savedBlueprints' => $savedBlueprints,
            'disciplineLogs' => $disciplineLogs,
            'disciplineSummary' => $disciplineSummary,
            'preTest' => $preTest,
            'postTest' => $postTest,
        ]);
    }

    public function printBlueprint(Request $request, ?SavedBlueprint $blueprint = null): View
    {
        $signatureData = null;

        if ($blueprint !== null && $blueprint->exists) {
            Gate::authorize('view', $blueprint);

            $age = $blueprint->profile_age;
            $burden = $blueprint->burden_category;
            $purposeGoal = $blueprint->purpose_goal ?? 'pensiun';
            $hasDebt = (bool) $blueprint->has_high_interest_debt;
            $hasEmergency = (bool) $blueprint->has_starter_emergency;
            $monthlyBudget = $blueprint->monthly_budget;
            $targetFutureValue = $blueprint->target_future_value;
            $horizonYears = $blueprint->target_horizon_years;
            $stepUpRatePct = (float) ($blueprint->step_up_rate_pct ?? 0);
            $expectedReturnPct = $blueprint->expected_return_pct;
            $signed = $blueprint->behavioral_contract_signed;
            $signerName = $blueprint->contract_signer_name ?: ($request->user()?->name ?? 'Investor Disiplin');
            $signatureData = $blueprint->contract_signature_data;
            $signedAt = $blueprint->contract_signed_at?->timezone('Asia/Jakarta')->format('d M Y H:i').' WIB';
            $label = $blueprint->blueprint_label;
        } else {
            $validated = $request->validate([
                'age' => ['nullable', 'integer', 'min:17', 'max:65'],
                'burden' => ['nullable', 'integer', 'in:0,1,2'],
                'purpose' => ['nullable', 'string', Rule::in(['pensiun', 'bebas_finansial', 'pendidikan', 'rumah'])],
                'has_debt' => ['nullable', 'boolean'],
                'has_emergency' => ['nullable', 'boolean'],
                'monthly_budget' => ['nullable', 'numeric', 'min:10000', 'max:1000000000'],
                'target_future_value' => ['nullable', 'numeric', 'min:1000000', 'max:1000000000000'],
                'horizon' => ['nullable', 'integer', 'min:1', 'max:50'],
                'step_up' => ['nullable', 'numeric', 'min:0', 'max:15'],
                'expected_return' => ['nullable', 'numeric', 'min:1', 'max:30'],
                'signed' => ['nullable', 'boolean'],
                'signer_name' => ['nullable', 'string', 'max:120'],
                'label' => ['nullable', 'string', 'max:100'],
            ]);

            $age = (int) ($validated['age'] ?? 24);
            $burden = BurdenCategory::from((int) ($validated['burden'] ?? 0));
            $purposeGoal = (string) ($validated['purpose'] ?? 'pensiun');
            $hasDebt = (bool) ($validated['has_debt'] ?? false);
            $hasEmergency = array_key_exists('has_emergency', $validated) ? (bool) $validated['has_emergency'] : true;
            $monthlyBudget = (float) ($validated['monthly_budget'] ?? 1500000);
            $targetFutureValue = (float) ($validated['target_future_value'] ?? 3000000000);
            $horizonYears = (int) ($validated['horizon'] ?? 25);
            $stepUpRatePct = (float) ($validated['step_up'] ?? 8);
            $expectedReturnPct = isset($validated['expected_return']) ? (float) $validated['expected_return'] : null;
            $signed = (bool) ($validated['signed'] ?? false);
            $signerName = trim((string) ($validated['signer_name'] ?? ($request->user()?->name ?? 'Investor Mandiri')));
            $signedAt = $signed ? now('Asia/Jakarta')->format('d M Y H:i').' WIB' : null;
            $label = trim((string) ($validated['label'] ?? 'Peta Finansial 1-Halaman'));
        }

        $allocation = $this->allocationService->calculate(
            $age,
            $burden,
            $monthlyBudget,
            $purposeGoal,
            $hasDebt,
            $hasEmergency
        );

        $activeReturnPct = $expectedReturnPct ?? $allocation['weighted_cagr_pct'];
        $projection = $this->mathService->projectForwardDca(
            $monthlyBudget,
            $horizonYears,
            $activeReturnPct,
            $stepUpRatePct
        );

        $user = $request->user();
        $assessmentQuery = LiteracyAssessment::query();
        if ($user) {
            $assessmentQuery->where('user_id', $user->id);
        } else {
            $assessmentQuery->where('session_key', $request->session()->getId());
        }
        $assessments = $assessmentQuery->latest()->get();

        return view('platform.blueprint-print', [
            'label' => $label,
            'age' => $age,
            'burden' => $burden,
            'purposeGoal' => $purposeGoal,
            'monthlyBudget' => $monthlyBudget,
            'targetFutureValue' => $targetFutureValue,
            'horizonYears' => $horizonYears,
            'stepUpRatePct' => $stepUpRatePct,
            'activeReturnPct' => $activeReturnPct,
            'allocation' => $allocation,
            'projectedNominal' => $projection['projected_nominal'],
            'totalPrincipal' => $projection['total_principal'],
            'realPurchasingPower' => $projection['real_purchasing_power'],
            'safeMonthlyIncomeReal' => $projection['safe_monthly_income_real'],
            'signed' => $signed,
            'signerName' => $signerName,
            'signatureData' => $signatureData,
            'signedAt' => $signedAt,
            'preTest' => $assessments->firstWhere('stage', 'PRE_TEST'),
            'postTest' => $assessments->firstWhere('stage', 'POST_TEST'),
        ]);
    }
}

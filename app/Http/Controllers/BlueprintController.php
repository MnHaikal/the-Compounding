<?php

namespace App\Http\Controllers;

use App\Enums\BurdenCategory;
use App\Http\Requests\StoreBlueprintRequest;
use App\Models\SavedBlueprint;
use App\Services\AssetAllocationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BlueprintController extends Controller
{
    public function __construct(
        private readonly AssetAllocationService $allocationService,
    ) {}

    public function store(StoreBlueprintRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $burden = BurdenCategory::from((int) $validated['burden_category']);

        $allocation = $this->allocationService->calculate(
            (int) $validated['profile_age'],
            $burden,
            (float) $validated['monthly_budget'],
            $validated['purpose_goal'],
            (bool) $validated['has_high_interest_debt'],
            (bool) $validated['has_starter_emergency']
        );

        $signed = (bool) $validated['behavioral_contract_signed'];

        $blueprint = SavedBlueprint::create([
            'user_id' => $request->user()->id,
            'blueprint_label' => $validated['blueprint_label'],
            'profile_age' => (int) $validated['profile_age'],
            'burden_category' => $burden,
            'purpose_goal' => $validated['purpose_goal'],
            'has_high_interest_debt' => (bool) $validated['has_high_interest_debt'],
            'has_starter_emergency' => (bool) $validated['has_starter_emergency'],
            'monthly_budget' => (float) $validated['monthly_budget'],
            'target_future_value' => (float) $validated['target_future_value'],
            'target_horizon_years' => (int) $validated['target_horizon_years'],
            'step_up_rate_pct' => (float) $validated['step_up_rate_pct'],
            'expected_return_pct' => (float) $validated['expected_return_pct'],
            'allocation_cash_pct' => $allocation['cash_pct'],
            'allocation_fixed_pct' => $allocation['fixed_pct'],
            'allocation_equity_pct' => $allocation['equity_pct'],
            'behavioral_contract_signed' => $signed,
            'contract_signer_name' => $signed ? $validated['contract_signer_name'] : null,
            'contract_signature_data' => $signed ? ($validated['contract_signature_data'] ?? null) : null,
            'contract_signed_at' => $signed ? now() : null,
        ]);

        return response()->json([
            'message' => 'Blueprint finansial berhasil divalidasi dan disimpan secara aman.',
            'blueprint' => [
                'id' => $blueprint->id,
                'blueprint_label' => $blueprint->blueprint_label,
                'profile_age' => $blueprint->profile_age,
                'burden_category' => $blueprint->burden_category->value,
                'burden_label' => $blueprint->burden_category->shortLabel(),
                'purpose_goal' => $blueprint->purpose_goal,
                'monthly_budget' => $blueprint->monthly_budget,
                'target_future_value' => $blueprint->target_future_value,
                'target_horizon_years' => $blueprint->target_horizon_years,
                'step_up_rate_pct' => $blueprint->step_up_rate_pct,
                'expected_return_pct' => $blueprint->expected_return_pct,
                'allocation_cash_pct' => $blueprint->allocation_cash_pct,
                'allocation_fixed_pct' => $blueprint->allocation_fixed_pct,
                'allocation_equity_pct' => $blueprint->allocation_equity_pct,
                'behavioral_contract_signed' => $blueprint->behavioral_contract_signed,
                'contract_signer_name' => $blueprint->contract_signer_name,
                'print_url' => route('blueprint.print', $blueprint),
                'created_at_formatted' => $blueprint->created_at?->timezone('Asia/Jakarta')->format('d M Y H:i'),
            ],
        ], 201);
    }

    public function destroy(Request $request, SavedBlueprint $blueprint): JsonResponse
    {
        Gate::authorize('delete', $blueprint);
        $blueprint->delete();

        return response()->json([
            'message' => 'Blueprint berhasil dihapus.',
        ]);
    }
}

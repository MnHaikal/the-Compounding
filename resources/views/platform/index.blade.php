@extends('layouts.app')

@section('title', 'The Compounding — Rencana Investasi & Ketahanan Finansial')

@section('content')
@php
    $bootPayload = [
        'assetClasses' => $assetClasses->map(fn ($a) => [
            'id' => $a->id,
            'code' => $a->code,
            'name' => $a->name,
            'historical_return_min' => $a->historical_return_min,
            'historical_return_max' => $a->historical_return_max,
            'default_benchmark_cagr' => $a->default_benchmark_cagr,
            'volatility_level' => $a->volatility_level->value,
            'description' => $a->description,
            'historical_basis' => $a->historical_basis,
        ])->values(),
        'historicalCrises' => $historicalCrises->map(fn ($c) => [
            'id' => $c->id,
            'crisis_name' => $c->crisis_name,
            'period_year' => $c->period_year,
            'ihsg_max_drawdown_pct' => $c->ihsg_max_drawdown_pct,
            'recovery_duration_months' => $c->recovery_duration_months,
            'lesson_learned' => $c->lesson_learned,
            'context_data' => $c->context_data,
        ])->values(),
        'valuationCases' => $valuationCases->map(fn ($v) => [
            'id' => $v->id,
            'emiten_symbol' => $v->emiten_symbol,
            'case_type' => $v->case_type->value,
            'title' => $v->title,
            'description' => $v->description,
            'fair_value_estimate' => $v->fair_value_estimate,
            'market_price_peak' => $v->market_price_peak,
            'financial_outcome_metrics' => $v->financial_outcome_metrics,
        ])->values(),
        'preQuizQuestions' => $preQuizQuestions,
        'postQuizQuestions' => $postQuizQuestions,
        'pojkDisclaimer' => $pojkDisclaimer,
        'isAuthenticated' => auth()->check(),
        'userName' => auth()->user()?->name ?? '',
        'preTest' => $preTest ? [
            'id' => $preTest->id,
            'stage' => $preTest->stage,
            'score_correct' => $preTest->score_correct,
            'total_questions' => $preTest->total_questions,
            'fomo_bias_score' => $preTest->fomo_bias_score,
            'compounding_logic_score' => $preTest->compounding_logic_score,
        ] : null,
        'postTest' => $postTest ? [
            'id' => $postTest->id,
            'stage' => $postTest->stage,
            'score_correct' => $postTest->score_correct,
            'total_questions' => $postTest->total_questions,
            'fomo_bias_score' => $postTest->fomo_bias_score,
            'compounding_logic_score' => $postTest->compounding_logic_score,
        ] : null,
        'savedBlueprints' => $savedBlueprints->map(fn ($b) => [
            'id' => $b->id,
            'blueprint_label' => $b->blueprint_label,
            'profile_age' => $b->profile_age,
            'burden_category' => $b->burden_category->value,
            'burden_label' => $b->burden_category->shortLabel(),
            'purpose_goal' => $b->purpose_goal ?? 'pensiun',
            'monthly_budget' => $b->monthly_budget,
            'target_future_value' => $b->target_future_value,
            'target_horizon_years' => $b->target_horizon_years,
            'step_up_rate_pct' => $b->step_up_rate_pct ?? 0,
            'expected_return_pct' => $b->expected_return_pct,
            'allocation_cash_pct' => $b->allocation_cash_pct,
            'allocation_fixed_pct' => $b->allocation_fixed_pct,
            'allocation_equity_pct' => $b->allocation_equity_pct,
            'behavioral_contract_signed' => $b->behavioral_contract_signed,
            'contract_signer_name' => $b->contract_signer_name,
            'print_url' => route('blueprint.print', $b),
            'created_at_formatted' => $b->created_at?->timezone('Asia/Jakarta')->format('d M Y H:i'),
        ])->values(),
        'disciplineLogs' => $disciplineLogs->map(fn ($l) => [
            'id' => $l->id,
            'log_date' => $l->log_date->format('Y-m-d'),
            'log_date_formatted' => $l->log_date->format('d M Y'),
            'nominal_invested' => $l->nominal_invested,
            'target_asset_class' => $l->target_asset_class,
            'disciplined_status' => $l->disciplined_status,
            'emotional_state' => $l->emotional_state->value,
            'reflection_note' => $l->reflection_note,
        ])->values(),
        'disciplineSummary' => $disciplineSummary,
        'routes' => [
            'literacySubmit' => route('literacy.submit'),
            'blueprintsStore' => route('blueprints.store'),
            'blueprintsBase' => url('/blueprints'),
            'disciplineStore' => route('discipline-logs.store'),
            'disciplineBase' => url('/discipline-logs'),
            'blueprintPrint' => route('blueprint.print'),
        ],
    ];
@endphp

<script type="application/json" id="compounding-boot-data" nonce="{{ $cspNonce }}">@json($bootPayload)</script>

<div x-data="compoundingEngine" x-cloak class="transition-colors duration-200" :class="activeModule === 'beranda' ? 'bg-white' : 'bg-[#F3F6F5]'">
    <div class="mx-auto max-w-7xl px-5 sm:px-8 py-6 sm:py-8 space-y-8">
        <div x-show="toastMessage" x-transition
             role="status"
             class="fixed bottom-5 right-5 z-50 max-w-md rounded-xl border px-4 py-3 text-sm font-medium shadow-lg"
             :class="toastType === 'error' ? 'border-red-300 bg-red-50 text-red-900' : 'border-[#0F3D3E] bg-[#0F3D3E] text-white'">
            <span x-text="toastMessage"></span>
        </div>

        <div id="workspace-nav" class="scroll-mt-20 rounded-2xl border border-slate-200/70 bg-[#F8FAFB] p-1.5">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-1.5">
                <template x-for="mod in modules" :key="mod.id">
                    <button type="button"
                            @click="setModule(mod.id)"
                            class="flex h-11 items-center justify-center sm:justify-start gap-2 rounded-xl px-3.5 text-center sm:text-left transition"
                            :class="activeModule === mod.id ? 'bg-[#0F3D3E] text-white shadow-sm' : 'bg-transparent text-slate-600 hover:bg-white hover:text-slate-900'">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg text-xs font-bold num-tabular"
                              :class="activeModule === mod.id ? 'bg-white/20 text-white' : 'bg-white text-slate-700 border border-slate-200/80'"
                              x-text="mod.step"></span>
                        <span class="text-xs sm:text-sm font-semibold truncate" x-text="mod.label"></span>
                    </button>
                </template>
            </div>
        </div>

        <div x-show="activeModule === 'beranda'">
            @include('platform.partials.landing-opening')
        </div>

        <div x-show="activeModule === 'profil'">
            @include('platform.partials.hero-profiler')
        </div>

        <div x-show="activeModule === 'kalkulator'">
            @include('platform.partials.compounding-workbench')
        </div>

        <div x-show="activeModule === 'antifomo'">
            @include('platform.partials.antifomo-valuation')
        </div>

        <div x-show="activeModule === 'krisis'">
            @include('platform.partials.crisis-longevity')
        </div>

        <div x-show="activeModule === 'komitmen'">
            @include('platform.partials.wisdom-commitment')
        </div>
    </div>
</div>
@endsection

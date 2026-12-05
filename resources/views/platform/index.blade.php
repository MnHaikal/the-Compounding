@extends('layouts.app')

@section('title', 'The Compounding — Panduan Investasi Rasional & Ketahanan Finansial')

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

<div x-data="compoundingEngine" x-cloak class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 space-y-10">
    <div x-show="toastMessage" x-transition
         role="status"
         class="fixed bottom-5 right-5 z-50 max-w-md rounded-lg border px-4 py-3 text-sm font-medium shadow-md"
         :class="toastType === 'error' ? 'border-red-300 bg-red-50 text-red-900' : 'border-[#0F3D3E] bg-[#0F3D3E] text-white'">
        <span x-text="toastMessage"></span>
    </div>

    @include('platform.partials.hero-profiler')

    <section id="pretest-banner" x-show="showPreTestDrawer || preTestResult" x-transition class="scroll-mt-24 wealth-panel p-5 sm:p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E]">Cek Insting Awal (Opsional &bull; 1 Menit)</span>
                    <template x-if="preTestResult">
                        <span class="rounded-md bg-[#ecfdf5] border border-emerald-200 px-2.5 py-0.5 text-xs font-semibold text-[#065f46] num-tabular" x-text="`Skor Awal: ${preTestResult.score_correct}/5`"></span>
                    </template>
                </div>
                <h2 class="font-serif text-xl font-semibold text-slate-900">Seberapa Tahan Kamu Terhadap Jebakan FOMO &amp; Investasi Bodong?</h2>
                <p class="text-sm text-slate-600">Jawab 5 skenario singkat sebelum mencoba kalkulator agar kamu bisa mengukur peningkatan pemahamanmu di akhir nanti.</p>
            </div>
            <button type="button" @click="showPreTestDrawer = !showPreTestDrawer" class="wealth-btn-secondary shrink-0">
                <span x-text="showPreTestDrawer ? 'Tutup Pertanyaan' : 'Buka 5 Pertanyaan Cepat'"></span>
            </button>
        </div>

        <div x-show="showPreTestDrawer" x-transition class="border-t border-slate-200 pt-5 space-y-4">
            <template x-for="(q, idx) in preQuizQuestions" :key="`top_pre_${q.id}`">
                <div class="wealth-subpanel p-4 space-y-2.5">
                    <p class="text-base font-medium text-slate-900"><span class="num-tabular font-bold text-[#0F3D3E] mr-1.5" x-text="`0${idx + 1}.`"></span><span x-text="q.prompt"></span></p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
                        <template x-for="(optText, optKey) in q.options" :key="`top_pre_${q.id}_${optKey}`">
                            <label class="flex items-start gap-2.5 rounded-lg border p-3 text-sm cursor-pointer transition"
                                   :class="preAnswers[q.id] === optKey ? 'border-[#0F3D3E] bg-white font-medium text-slate-900 ring-1 ring-[#0F3D3E]' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300'">
                                <input type="radio" :name="`top_pre_${q.id}`" :value="optKey" x-model="preAnswers[q.id]" class="mt-1 text-[#0F3D3E] focus:ring-[#0F3D3E]">
                                <span><strong class="uppercase mr-1" x-text="`${optKey}.`"></strong><span x-text="optText"></span></span>
                            </label>
                        </template>
                    </div>
                    <template x-if="getQuestionBreakdown(preTestResult, q.id)">
                        <div class="rounded-lg border p-3 text-sm"
                             :class="getQuestionBreakdown(preTestResult, q.id).is_correct ? 'border-emerald-200 bg-[#ecfdf5] text-[#065f46]' : 'border-red-200 bg-red-50 text-red-900'">
                            <p class="font-semibold" x-text="getQuestionBreakdown(preTestResult, q.id).is_correct ? 'Jawabanmu Tepat.' : `Kurang Tepat (Jawaban benar: ${getQuestionBreakdown(preTestResult, q.id).correct.toUpperCase()}).`"></p>
                            <p class="mt-0.5 text-slate-700" x-text="getQuestionBreakdown(preTestResult, q.id).explanation"></p>
                        </div>
                    </template>
                </div>
            </template>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <button type="button" @click="submitQuiz('PRE_TEST')" :disabled="quizSubmitting" class="wealth-btn-primary">
                    <span x-show="!quizSubmitting">Nilai &amp; Simpan Skor Awal</span>
                    <span x-show="quizSubmitting">Menilai...</span>
                </button>
                <button type="button" @click="showPreTestDrawer = false; setModule('kalkulator')" class="wealth-btn-secondary">
                    Lanjut ke Kalkulator Masa Depan &rarr;
                </button>
            </div>
        </div>
    </section>

    <div id="workspace-nav" class="scroll-mt-24 wealth-panel p-2">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
            <template x-for="mod in modules" :key="mod.id">
                <button type="button"
                        @click="setModule(mod.id)"
                        class="flex h-11 items-center gap-2.5 rounded-lg px-3.5 text-left transition"
                        :class="activeModule === mod.id ? 'bg-[#0F3D3E] text-white' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 hover:text-slate-900'">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded text-xs font-bold num-tabular"
                          :class="activeModule === mod.id ? 'bg-white/20 text-white' : 'bg-white border border-slate-200 text-slate-700'"
                          x-text="mod.step"></span>
                    <span class="text-xs sm:text-sm font-semibold truncate" x-text="mod.label"></span>
                </button>
            </template>
        </div>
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
@endsection

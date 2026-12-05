@extends('layouts.app')

@section('title', 'The Compounding — Behavioral Value-Investing & Financial Longevity')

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
        'quizQuestions' => $quizQuestions,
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
            'monthly_budget' => $b->monthly_budget,
            'target_future_value' => $b->target_future_value,
            'target_horizon_years' => $b->target_horizon_years,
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

<div x-data="compoundingEngine" x-cloak class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 space-y-6">
    <div x-show="toastMessage" x-transition
         class="fixed bottom-5 right-5 z-50 max-w-md rounded-xl border px-4 py-3 text-xs sm:text-sm font-semibold shadow-xl"
         :class="toastType === 'error' ? 'border-rose-300 bg-rose-50 text-rose-900' : 'border-ink-800 bg-ink-950 text-white'">
        <span x-text="toastMessage"></span>
    </div>

    <section class="panel-card overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12">
            <div class="lg:col-span-7 p-6 sm:p-8 space-y-4">
                <div class="inline-flex items-center gap-2 rounded-full border border-ink-200 bg-ink-50 px-3 py-1 text-[11px] font-semibold text-ink-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-600"></span>
                    <span>Riset Perilaku Investasi &amp; Data Historis 20 Tahun BEI</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-ink-950 leading-[1.2]">
                    Kalibrasi Keputusan Investasi Jangka Panjang Berbasis Fundamental &amp; Disiplin Perilaku
                </h1>
                <p class="text-sm text-ink-600 leading-relaxed max-w-2xl">
                    Dirancang untuk membantu investor ritel Indonesia merancang alokasi aset adaptif, menguji ketahanan portofolio terhadap krisis historis, serta menyaring risiko saham spekulatif dan penawaran imbal hasil tidak wajar.
                </p>

                <div class="pt-1 flex flex-wrap items-center gap-2">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-ink-500 mr-1">Simulasi Cepat Profil:</span>
                    <button type="button" @click="applyPersonaPreset('genz')" class="rounded-lg border border-ink-200 bg-white hover:border-brand-600 hover:bg-brand-50/50 px-3 py-1.5 text-xs font-semibold text-ink-800 transition">
                        Gen Z &bull; 21 Thn
                    </button>
                    <button type="button" @click="applyPersonaPreset('sandwich')" class="rounded-lg border border-ink-200 bg-white hover:border-brand-600 hover:bg-brand-50/50 px-3 py-1.5 text-xs font-semibold text-ink-800 transition">
                        Sandwich Gen &bull; 32 Thn
                    </button>
                    <button type="button" @click="applyPersonaPreset('latestarter')" class="rounded-lg border border-ink-200 bg-white hover:border-brand-600 hover:bg-brand-50/50 px-3 py-1.5 text-xs font-semibold text-ink-800 transition">
                        Usia Matang &bull; 43 Thn
                    </button>
                </div>
            </div>

            <div class="lg:col-span-5 border-t lg:border-t-0 lg:border-l border-ink-200 bg-ink-50/60 p-6 sm:p-7 flex flex-col justify-between gap-4">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-ink-500">Ringkasan Parameter Aktif</span>
                    <span class="text-[11px] font-semibold text-brand-700" x-text="allocationProfile.modeLabel"></span>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-xl border border-ink-200/80 bg-white p-3.5">
                        <p class="text-[11px] font-medium text-ink-500">Profil &amp; Kapasitas</p>
                        <p class="mt-1 tabular-nums-mono text-base font-bold text-ink-950" x-text="`${age} Thn • ${formatCompactIDR(monthlyBudget)}/bln`"></p>
                        <p class="mt-0.5 text-[11px] text-ink-500 truncate" x-text="allocationProfile.personaLabel"></p>
                    </div>
                    <div class="rounded-xl border border-ink-200/80 bg-white p-3.5">
                        <p class="text-[11px] font-medium text-ink-500">Alokasi (Ekuitas / SBN / Kas)</p>
                        <p class="mt-1 tabular-nums-mono text-base font-bold text-ink-950" x-text="`${allocationProfile.equityPct}% / ${allocationProfile.fixedPct}% / ${allocationProfile.cashPct}%`"></p>
                        <p class="mt-0.5 text-[11px] text-brand-700 font-medium" x-text="`CAGR acuan ${allocationProfile.weightedCagr}% p.a.`"></p>
                    </div>
                    <div class="rounded-xl border border-ink-200/80 bg-white p-3.5">
                        <p class="text-[11px] font-medium text-ink-500">Proyeksi Nilai Akhir</p>
                        <p class="mt-1 tabular-nums-mono text-base font-bold text-brand-800" x-text="formatCompactIDR(forwardSimulation.finalNominal)"></p>
                        <p class="mt-0.5 text-[11px] text-ink-500" x-text="`Horison ${horizonYears} tahun`"></p>
                    </div>
                    <div class="rounded-xl border border-ink-200/80 bg-white p-3.5">
                        <p class="text-[11px] font-medium text-ink-500">Evaluasi &amp; Komitmen</p>
                        <p class="mt-1 tabular-nums-mono text-base font-bold text-ink-950" x-text="postTestResult ? `${postTestResult.score_correct}/5 Post-Test` : (preTestResult ? `${preTestResult.score_correct}/5 Pre-Test` : 'Belum Uji')"></p>
                        <p class="mt-0.5 text-[11px]" :class="contractSigned ? 'text-brand-700 font-semibold' : 'text-ink-500'" x-text="contractSigned ? 'Kontrak Disahkan' : 'Menunggu Pengesahan'"></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <nav aria-label="Navigasi Alur Platform" class="panel-card p-1.5">
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-1.5">
            <template x-for="stage in stages" :key="stage.id">
                <button type="button"
                        @click="setStage(stage.id)"
                        class="flex items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-left transition"
                        :class="activeStage === stage.id
                            ? 'bg-ink-950 text-white shadow-sm'
                            : 'bg-transparent text-ink-600 hover:bg-ink-100/80 hover:text-ink-950'">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md font-mono text-[11px] font-bold"
                          :class="activeStage === stage.id ? 'bg-brand-600 text-white' : 'bg-ink-100 text-ink-700'"
                          x-text="stage.step"></span>
                    <span class="text-xs font-semibold leading-tight" x-text="stage.label"></span>
                </button>
            </template>
        </div>
    </nav>

    <div x-show="activeStage === 'pretest'">
        @include('platform.partials.stage-pretest')
    </div>

    <div x-show="activeStage === 'profiler'">
        @include('platform.partials.stage-profiler')
    </div>

    <div x-show="activeStage === 'compounding'">
        @include('platform.partials.stage-compounding')
    </div>

    <div x-show="activeStage === 'shield'">
        @include('platform.partials.stage-shield')
    </div>

    <div x-show="activeStage === 'commitment'">
        @include('platform.partials.stage-commitment')
    </div>
</div>
@endsection

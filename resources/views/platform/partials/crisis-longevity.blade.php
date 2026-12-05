<section id="uji-krisis" class="scroll-mt-24 space-y-8">
    <div class="border-b border-slate-200 pb-4">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E]">Langkah 4 &bull; Ketahanan Jangka Panjang</p>
        <h2 class="mt-0.5 font-serif text-3xl font-semibold tracking-tight text-slate-900">Investor Sabar (30–50 Tahun) vs. Krisis Pasar</h2>
        <p class="mt-1 text-sm text-slate-600">Loss aversion = dorongan panik menjual saat harga turun sementara.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-4 wealth-panel p-6 space-y-4">
            <h3 class="font-serif text-xl font-semibold text-slate-900">Ujian 30–50 Tahun</h3>

            <div>
                <div class="flex justify-between text-sm mb-1">
                    <label for="pat-years" class="font-medium text-slate-800">Rentang Waktu</label>
                    <span class="num-tabular font-bold text-[#0F3D3E]" x-text="`${disciplineHorizonYears} Tahun`"></span>
                </div>
                <input id="pat-years" type="range" min="30" max="50" step="1" x-model.number="disciplineHorizonYears" class="range-slider">
            </div>

            <div>
                <label for="pat-dca" class="block text-sm font-medium text-slate-800 mb-1">Setoran Bulanan</label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-500">Rp</span>
                    <input id="pat-dca" type="text" inputmode="numeric"
                           x-effect="if (document.activeElement !== $el) $el.value = formatThousands(disciplineMonthlyDca)"
                           @focus="$el.value = disciplineMonthlyDca ? String(disciplineMonthlyDca) : ''; $el.select()"
                           @input="updateRawDisciplineDca($event.target.value)"
                           @blur="normalizeDisciplineDca(); $el.value = formatThousands(disciplineMonthlyDca)"
                           class="wealth-input num-tabular pl-10 font-semibold">
                </div>
            </div>

            <div>
                <div class="flex justify-between text-sm mb-1">
                    <label for="pat-drag" class="font-medium text-slate-800">Rugi Salah Waktu</label>
                    <span class="num-tabular font-bold text-[#DC2626]" x-text="`-${hastyLossAversionDragPct}% / thn`"></span>
                </div>
                <input id="pat-drag" type="range" min="1" max="10" step="0.5" x-model.number="hastyLossAversionDragPct" class="range-slider">
                <div class="mt-2 flex flex-wrap gap-1.5">
                    <button type="button" @click="hastyLossAversionDragPct = 6.0" class="wealth-chip text-xs">Pemula (-6%)</button>
                    <button type="button" @click="hastyLossAversionDragPct = 4.5" class="wealth-chip text-xs">Menengah (-4,5%)</button>
                    <button type="button" @click="hastyLossAversionDragPct = 2.5" class="wealth-chip text-xs">Terlatih (-2,5%)</button>
                </div>
            </div>

            <div class="wealth-subpanel p-3.5 space-y-1.5 text-sm num-tabular">
                <div class="flex justify-between"><span class="text-slate-600">Investor Sabar:</span><strong class="text-[#059669]" x-text="formatCompactIDR(patientVsHastyResult.endPatient)"></strong></div>
                <div class="flex justify-between"><span class="text-slate-600">Trader Tergesa:</span><strong class="text-[#DC2626]" x-text="formatCompactIDR(patientVsHastyResult.endHasty)"></strong></div>
                <div class="flex justify-between border-t border-slate-200 pt-1.5 font-bold"><span>Selisih:</span><span class="text-[#0F3D3E]" x-text="`+${formatCompactIDR(patientVsHastyResult.wealthDifference)}`"></span></div>
            </div>
        </div>

        <div class="lg:col-span-8 wealth-panel p-6 space-y-4">
            <h3 class="text-sm font-semibold text-slate-800">Efek Biaya Broker (0,15% Beli / 0,25% Jual) &amp; Panik Jual-Beli</h3>
            <div class="h-64 relative">
                <canvas x-ref="patientVsHastyChart"></canvas>
            </div>
            <div class="insight-box py-3">
                <p class="text-sm font-medium text-slate-800" x-text="patientVsHastyInsightText"></p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-4 wealth-panel p-6 space-y-4">
            <div>
                <h3 class="font-serif text-xl font-semibold text-slate-900">Mesin Waktu Krisis IHSG</h3>
                <p class="mt-0.5 text-xs text-slate-500">IHSG = indeks rata-rata harga seluruh saham di BEI.</p>
            </div>

            <div class="grid grid-cols-3 gap-2">
                <template x-for="(crisis, idx) in historicalCrises" :key="crisis.id">
                    <button type="button" @click="selectCrisisPeriod(idx)"
                            class="h-11 rounded-lg border text-xs font-semibold transition"
                            :class="selectedCrisisIndex === idx ? 'border-[#0F3D3E] bg-[#0F3D3E] text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50'"
                            x-text="crisis.period_year"></button>
                </template>
            </div>

            <template x-if="activeCrisis">
                <div class="wealth-subpanel p-3.5 space-y-1">
                    <p class="text-sm font-bold text-slate-900" x-text="activeCrisis.crisis_name"></p>
                    <p class="text-xs font-semibold text-[#DC2626] num-tabular" x-text="`Turun -${activeCrisis.ihsg_max_drawdown_pct}% • Pulih ${activeCrisis.recovery_duration_months} bln`"></p>
                </div>
            </template>

            <div class="space-y-2">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E]">Saat Portofoliomu Merah, Apa Pilihanmu?</p>
                <button type="button" @click="chooseCrisisReaction('stay_dca')"
                        class="w-full h-11 rounded-lg border px-3 text-xs sm:text-sm font-semibold transition text-left"
                        :class="crisisChoiceMade && crisisStrategy === 'stay_dca' ? 'border-[#059669] bg-[#ecfdf5] text-[#065f46]' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50'">
                    Tetap Tenang &amp; Lanjut Cicilan (DCA)
                </button>
                <button type="button" @click="chooseCrisisReaction('panic_sell')"
                        class="w-full h-11 rounded-lg border px-3 text-xs sm:text-sm font-semibold transition text-left"
                        :class="crisisChoiceMade && crisisStrategy === 'panic_sell' ? 'border-[#DC2626] bg-red-50 text-[#DC2626]' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50'">
                    Jual Semua Sekarang Karena Takut
                </button>
                <template x-if="crisisChoiceMade && activeCrisis">
                    <p class="rounded-md border p-2.5 text-xs font-medium"
                       :class="crisisStrategy === 'stay_dca' ? 'border-emerald-200 bg-[#ecfdf5] text-[#065f46]' : 'border-red-200 bg-red-50 text-red-900'"
                       x-text="crisisStrategy === 'stay_dca' ? 'Tepat: Kamu membeli unit di harga diskon krisis.' : 'Terjebak Panik: Kerugian terkunci permanen di dasar krisis.'"></p>
                </template>
            </div>
        </div>

        <div class="lg:col-span-8 wealth-panel p-6 space-y-4">
            <div class="grid grid-cols-3 gap-3 border-b border-slate-200 pb-3 num-tabular">
                <div>
                    <p class="text-xs text-slate-500">Modal Disetor</p>
                    <p class="mt-0.5 text-base sm:text-lg font-bold text-slate-900" x-text="formatIDR(crisisSimulation.totalCost)"></p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Tetap DCA</p>
                    <p class="mt-0.5 text-base sm:text-lg font-bold text-[#059669]" x-text="formatIDR(crisisSimulation.endDca)"></p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Selisih vs Panik</p>
                    <p class="mt-0.5 text-base sm:text-lg font-bold text-[#0F3D3E]" x-text="`+${formatIDR(crisisSimulation.recoveryAlpha)}`"></p>
                </div>
            </div>

            <div class="h-60 relative">
                <canvas x-ref="crisisChart"></canvas>
            </div>

            <div class="insight-box py-3">
                <p class="text-sm font-medium text-slate-800" x-text="crisisInsightText"></p>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap justify-between gap-3">
        <button type="button" @click="setModule('antifomo')" class="wealth-btn-secondary">&larr; Kembali</button>
        <button type="button" @click="setModule('komitmen')" class="wealth-btn-primary">Lanjut: Pustaka, Kuis &amp; Cetak Peta &rarr;</button>
    </div>
</section>

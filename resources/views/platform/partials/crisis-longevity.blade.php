<section id="uji-krisis" class="scroll-mt-24 space-y-8">
    <div class="border-b border-slate-200 pb-5 max-w-3xl">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E]">Langkah 4 &bull; Ujian Kesabaran &amp; Krisis Sejarah</p>
        <h2 class="mt-1 font-serif text-3xl font-semibold tracking-tight text-slate-900">Mengapa Investor Sabar Menang Melawan Trader Tergesa-gesa</h2>
        <p class="mt-2 text-base text-slate-600">
            <strong>Loss Aversion</strong> = Rasa sakit kehilangan uang saat pasar turun sementara, yang sering membuat pemula panik menjual di harga paling murah.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-4 wealth-panel p-6 space-y-5">
            <div>
                <h3 class="font-serif text-xl font-semibold text-slate-900">Simulasi 30–50 Tahun</h3>
                <p class="mt-1 text-sm text-slate-600">Biaya transaksi harian (0,15% beli + 0,25% jual) terlihat kecil, tetapi menggerus kekayaan jika diulang bertahun-tahun.</p>
            </div>

            <div>
                <div class="flex justify-between text-sm mb-1.5">
                    <label for="pat-years" class="font-medium text-slate-800">Rentang Waktu</label>
                    <span class="num-tabular font-bold text-[#0F3D3E]" x-text="`${disciplineHorizonYears} Tahun`"></span>
                </div>
                <input id="pat-years" type="range" min="30" max="50" step="1" x-model.number="disciplineHorizonYears" class="range-slider">
            </div>

            <div>
                <label for="pat-dca" class="block text-sm font-medium text-slate-800 mb-1.5">Setoran Bulanan</label>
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
                <div class="flex justify-between text-sm mb-1.5">
                    <label for="pat-drag" class="font-medium text-slate-800">Kerugian Salah Waktu Jual-Beli</label>
                    <span class="num-tabular font-bold text-[#DC2626]" x-text="`-${hastyLossAversionDragPct}% / thn`"></span>
                </div>
                <input id="pat-drag" type="range" min="1" max="10" step="0.5" x-model.number="hastyLossAversionDragPct" class="range-slider">
                <div class="mt-2 flex flex-wrap gap-1.5">
                    <button type="button" @click="hastyLossAversionDragPct = 6.0" class="wealth-chip text-xs">Pemula Panikan (-6%)</button>
                    <button type="button" @click="hastyLossAversionDragPct = 4.5" class="wealth-chip text-xs">Menengah (-4,5%)</button>
                    <button type="button" @click="hastyLossAversionDragPct = 2.5" class="wealth-chip text-xs">Terlatih (-2,5%)</button>
                </div>
            </div>

            <div class="wealth-subpanel p-4 space-y-2 text-sm num-tabular">
                <div class="flex justify-between"><span class="text-slate-600">Investor Sabar:</span><strong class="text-[#059669]" x-text="formatCompactIDR(patientVsHastyResult.endPatient)"></strong></div>
                <div class="flex justify-between"><span class="text-slate-600">Trader Tergesa-gesa:</span><strong class="text-[#DC2626]" x-text="formatCompactIDR(patientVsHastyResult.endHasty)"></strong></div>
                <div class="flex justify-between border-t border-slate-200 pt-2 font-bold"><span class="text-slate-900">Selisih Hasil:</span><span class="text-[#0F3D3E]" x-text="`+${formatCompactIDR(patientVsHastyResult.wealthDifference)}`"></span></div>
            </div>
        </div>

        <div class="lg:col-span-8 wealth-panel p-6 space-y-5">
            <h3 class="text-base font-semibold text-slate-900">Perbandingan Hasil Bersih Investasi Jangka Panjang</h3>
            <div class="h-72 relative">
                <canvas x-ref="patientVsHastyChart"></canvas>
            </div>
            <div class="insight-box">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E] mb-1">Kesimpulan Kedisiplinan</p>
                <p x-text="patientVsHastyInsightText"></p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-4 wealth-panel p-6 space-y-5">
            <div>
                <h3 class="font-serif text-xl font-semibold text-slate-900">Mesin Waktu Krisis IHSG</h3>
                <p class="mt-1 text-sm text-slate-600">IHSG = indeks rata-rata harga saham di Bursa Efek Indonesia. Pilih krisis besar dan uji sikapmu saat pasar anjlok.</p>
            </div>

            <div class="grid grid-cols-3 gap-2">
                <template x-for="(crisis, idx) in historicalCrises" :key="crisis.id">
                    <button type="button" @click="selectCrisisPeriod(idx)"
                            class="h-11 rounded-lg border text-sm font-semibold transition"
                            :class="selectedCrisisIndex === idx ? 'border-[#0F3D3E] bg-[#0F3D3E] text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50'"
                            x-text="crisis.period_year"></button>
                </template>
            </div>

            <template x-if="activeCrisis">
                <div class="wealth-subpanel p-4 space-y-2.5">
                    <p class="text-sm font-bold text-slate-900" x-text="activeCrisis.crisis_name"></p>
                    <p class="text-xs font-medium text-[#DC2626] num-tabular" x-text="`Penurunan Terdalam: -${activeCrisis.ihsg_max_drawdown_pct}% • Pulih dalam ${activeCrisis.recovery_duration_months} bulan`"></p>
                    <p class="text-xs text-slate-600 leading-relaxed" x-text="activeCrisis.context_data.macro_context"></p>
                </div>
            </template>

            <div class="rounded-lg border border-slate-200 bg-white p-4 space-y-2.5">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E]">Simulasi Keputusan Saat Pasar Anjlok</p>
                <p class="text-sm font-medium text-slate-800">Bayangkan portofoliomu merah tajam saat krisis ini. Apa tindakanmu?</p>
                <div class="grid grid-cols-1 gap-2">
                    <button type="button" @click="chooseCrisisReaction('stay_dca')"
                            class="h-11 rounded-lg border px-3 text-sm font-semibold transition text-left"
                            :class="crisisChoiceMade && crisisStrategy === 'stay_dca' ? 'border-[#059669] bg-[#ecfdf5] text-[#065f46]' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50'">
                        Tetap Tenang &amp; Teruskan Cicilan (DCA)
                    </button>
                    <button type="button" @click="chooseCrisisReaction('panic_sell')"
                            class="h-11 rounded-lg border px-3 text-sm font-semibold transition text-left"
                            :class="crisisChoiceMade && crisisStrategy === 'panic_sell' ? 'border-[#DC2626] bg-red-50 text-[#DC2626]' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50'">
                        Jual Semua Sekarang Agar Tidak Rugi Lebih Dalam
                    </button>
                </div>
                <template x-if="crisisChoiceMade && activeCrisis">
                    <div class="rounded-md border p-3 text-xs leading-relaxed"
                         :class="crisisStrategy === 'stay_dca' ? 'border-emerald-200 bg-[#ecfdf5] text-[#065f46]' : 'border-red-200 bg-red-50 text-red-900'">
                        <p class="font-bold" x-text="crisisStrategy === 'stay_dca' ? 'Keputusan Tepat: Kamu Memetik Diskon Krisis' : 'Jebakan Panik: Rugi Permanen Terkunci'"></p>
                        <p class="mt-1 text-slate-700" x-text="activeCrisis.lesson_learned"></p>
                    </div>
                </template>
            </div>
        </div>

        <div class="lg:col-span-8 wealth-panel p-6 space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 border-b border-slate-200 pb-4 num-tabular">
                <div>
                    <p class="text-xs font-medium text-slate-500">Total Modal Disetor</p>
                    <p class="mt-1 text-lg font-bold text-slate-900" x-text="formatIDR(crisisSimulation.totalCost)"></p>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500">Hasil Jika Bertahan + DCA</p>
                    <p class="mt-1 text-lg font-bold text-[#059669]" x-text="formatIDR(crisisSimulation.endDca)"></p>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500">Selisih vs Panik Jual</p>
                    <p class="mt-1 text-lg font-bold text-[#0F3D3E]" x-text="`+${formatIDR(crisisSimulation.recoveryAlpha)}`"></p>
                </div>
            </div>

            <div class="h-64 relative">
                <canvas x-ref="crisisChart"></canvas>
            </div>

            <div class="insight-box">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E] mb-1">Kesimpulan Uji Krisis</p>
                <p x-text="crisisInsightText"></p>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap justify-between gap-3">
        <button type="button" @click="setModule('antifomo')" class="wealth-btn-secondary">&larr; Kembali ke Anti-FOMO</button>
        <button type="button" @click="setModule('komitmen')" class="wealth-btn-primary">Lanjut ke Langkah 5: Pustaka, Kuis &amp; Cetak Peta &rarr;</button>
    </div>
</section>

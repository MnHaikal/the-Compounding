<div class="space-y-6">
    <div class="panel-card p-6 sm:p-7">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-ink-200 pb-4 mb-6">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-brand-700">Perencanaan Kekayaan Dua Arah</p>
                <h2 class="mt-1 text-xl font-extrabold tracking-tight text-ink-950">Kalkulator Pertumbuhan Majemuk &amp; Target Pensiun</h2>
                <p class="mt-0.5 text-xs text-ink-600">Simulasikan akumulasi Dollar-Cost Averaging (Forward) atau hitung kebutuhan setoran dari target dana akhir Anda (Reverse).</p>
            </div>
            <div class="inline-flex rounded-xl border border-ink-200 bg-ink-100/80 p-1">
                <button type="button" @click="plannerMode = 'forward'"
                        class="rounded-lg px-4 py-1.5 text-xs font-semibold transition"
                        :class="plannerMode === 'forward' ? 'bg-white text-ink-950 shadow-sm' : 'text-ink-600 hover:text-ink-950'">
                    Simulasi Forward DCA
                </button>
                <button type="button" @click="plannerMode = 'reverse'"
                        class="rounded-lg px-4 py-1.5 text-xs font-semibold transition"
                        :class="plannerMode === 'reverse' ? 'bg-white text-ink-950 shadow-sm' : 'text-ink-600 hover:text-ink-950'">
                    Hitung Mundur Target
                </button>
            </div>
        </div>

        <div x-show="plannerMode === 'forward'" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-4 space-y-4">
                <div>
                    <div class="flex justify-between text-xs mb-1.5">
                        <label class="font-bold text-ink-800">Horison Investasi</label>
                        <span class="tabular-nums-mono font-extrabold text-brand-700" x-text="`${horizonYears} Tahun`"></span>
                    </div>
                    <input type="range" min="1" max="50" step="1" x-model.number="horizonYears" class="range-slider">
                </div>

                <div>
                    <div class="flex justify-between text-xs mb-1.5">
                        <label class="font-bold text-ink-800">Step-Up DCA Tahunan</label>
                        <span class="tabular-nums-mono font-extrabold text-brand-700" x-text="`${stepUpRatePct}% / thn`"></span>
                    </div>
                    <input type="range" min="0" max="15" step="1" x-model.number="stepUpRatePct" class="range-slider">
                    <p class="mt-1 text-[11px] text-ink-500">Kenaikan nominal setoran berkala 5%–15% per tahun mengikuti pertumbuhan pendapatan.</p>
                </div>

                <div>
                    <div class="flex justify-between text-xs mb-1.5">
                        <label class="font-bold text-ink-800">Asumsi Imbal Hasil (CAGR)</label>
                        <span class="tabular-nums-mono font-extrabold" :class="expectedReturnPct > 15 ? 'text-rose-700' : 'text-brand-700'" x-text="`${Number(expectedReturnPct).toFixed(1)}% p.a.`"></span>
                    </div>
                    <input type="range" min="3" max="25" step="0.5" x-model.number="expectedReturnPct" class="range-slider">
                </div>

                <div>
                    <label class="block text-xs font-bold text-ink-800 mb-1.5">Target Dana Kebebasan Finansial (IDR)</label>
                    <input type="number" min="1000000" step="50000000" x-model.number="targetFutureValue" class="input-field tabular-nums-mono">
                </div>

                <div class="rounded-xl border p-4 transition"
                     :class="realityCheck.status === 'danger'
                        ? 'border-rose-300 bg-rose-50/80'
                        : (realityCheck.status === 'warning' ? 'border-amber-300 bg-amber-50/80' : 'border-emerald-200 bg-emerald-50/60')">
                    <p class="text-[11px] font-bold uppercase tracking-wider"
                       :class="realityCheck.status === 'danger' ? 'text-rose-800' : (realityCheck.status === 'warning' ? 'text-amber-800' : 'text-emerald-900')">
                        Kompas Kewarasan Investor
                    </p>
                    <div class="mt-2 h-2 w-full rounded-full bg-gradient-to-r from-emerald-500 via-amber-400 to-rose-600 relative overflow-hidden">
                        <div class="absolute top-0 bottom-0 w-1.5 bg-ink-950 ring-2 ring-white" :style="`left: calc(${realityCheck.barPct}% - 3px)`"></div>
                    </div>
                    <p class="mt-2 text-xs font-bold"
                       :class="realityCheck.status === 'danger' ? 'text-rose-900' : (realityCheck.status === 'warning' ? 'text-amber-900' : 'text-emerald-950')"
                       x-text="realityCheck.zoneLabel"></p>
                    <p class="mt-1 text-[11px] text-ink-700 leading-relaxed" x-text="realityCheck.message"></p>
                </div>
            </div>

            <div class="lg:col-span-8 space-y-4">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="rounded-xl border border-ink-200 bg-ink-50/70 p-3.5">
                        <p class="text-[11px] font-medium text-ink-500">Total Pokok Disetor</p>
                        <p class="mt-1 tabular-nums-mono text-sm sm:text-base font-extrabold text-ink-900" x-text="formatCompactIDR(forwardSimulation.finalPrincipal)"></p>
                    </div>
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-3.5">
                        <p class="text-[11px] font-medium text-emerald-800">Nilai Nominal Akhir</p>
                        <p class="mt-1 tabular-nums-mono text-sm sm:text-base font-extrabold text-emerald-950" x-text="formatCompactIDR(forwardSimulation.finalNominal)"></p>
                    </div>
                    <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-3.5">
                        <p class="text-[11px] font-medium text-amber-800">Daya Beli Riil (Inflasi 3,5%)</p>
                        <p class="mt-1 tabular-nums-mono text-sm sm:text-base font-extrabold text-amber-950" x-text="formatCompactIDR(forwardSimulation.finalReal)"></p>
                    </div>
                    <div class="rounded-xl border border-ink-900 bg-ink-950 text-white p-3.5">
                        <p class="text-[11px] font-medium text-ink-300">Usia Capaian Target</p>
                        <p class="mt-1 tabular-nums-mono text-sm sm:text-base font-extrabold"
                           :class="forwardSimulation.beatsRetirementAge ? 'text-brand-400' : 'text-amber-300'"
                           x-text="forwardSimulation.freedomAge !== null ? `${forwardSimulation.freedomAge} Thn` : `>${age + horizonYears} Thn`"></p>
                        <p class="text-[10px] text-ink-400" x-text="forwardSimulation.beatsRetirementAge ? 'Sebelum usia pensiun 56 thn' : 'Acuan pensiun formal: 56 thn'"></p>
                    </div>
                </div>

                <div class="rounded-xl border border-ink-200 bg-white p-4">
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-xs font-bold text-ink-800">Proyeksi Kurva Akumulasi Modal vs. Nilai Riil Daya Beli</p>
                        <span class="tabular-nums-mono text-xs font-bold text-brand-700" x-text="`Rasio Pertumbuhan: ${forwardSimulation.multiplier}x`"></span>
                    </div>
                    <div class="h-72 relative">
                        <canvas x-ref="forwardChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="plannerMode === 'reverse'" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-5 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-ink-800 mb-1.5">Target Dana Masa Depan (IDR)</label>
                    <input type="number" min="10000000" step="100000000" x-model.number="targetFutureValue" class="input-field tabular-nums-mono">
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        <button type="button" @click="targetFutureValue = 1000000000" class="rounded-lg border border-ink-200 bg-ink-50 px-2.5 py-1 text-[11px] font-semibold text-ink-700">Rp1 Miliar</button>
                        <button type="button" @click="targetFutureValue = 3000000000" class="rounded-lg border border-ink-200 bg-ink-50 px-2.5 py-1 text-[11px] font-semibold text-ink-700">Rp3 Miliar</button>
                        <button type="button" @click="targetFutureValue = 5000000000" class="rounded-lg border border-ink-200 bg-ink-50 px-2.5 py-1 text-[11px] font-semibold text-ink-700">Rp5 Miliar</button>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between text-xs mb-1.5">
                        <label class="font-bold text-ink-800">Jangka Waktu Target</label>
                        <span class="tabular-nums-mono font-extrabold text-brand-700" x-text="`${reverseYears} Tahun`"></span>
                    </div>
                    <input type="range" min="1" max="50" step="1" x-model.number="reverseYears" class="range-slider">
                </div>

                <div>
                    <div class="flex justify-between text-xs mb-1.5">
                        <label class="font-bold text-ink-800">Asumsi Imbal Hasil Tahunan</label>
                        <span class="tabular-nums-mono font-extrabold text-brand-700" x-text="`${Number(reverseReturnPct).toFixed(1)}% p.a.`"></span>
                    </div>
                    <input type="range" min="4" max="15" step="0.5" x-model.number="reverseReturnPct" class="range-slider">
                </div>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="rounded-2xl bg-ink-950 text-white p-5">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-brand-300">Kebutuhan Setoran Bulanan</p>
                    <p class="mt-2 tabular-nums-mono text-2xl sm:text-3xl font-extrabold" x-text="formatIDR(reverseGoalResult.requiredMonthly)"></p>
                    <p class="mt-2 text-xs text-ink-300">Konsisten disisihkan setiap bulan selama <span class="font-bold text-white" x-text="reverseYears"></span> tahun.</p>
                </div>

                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-900">Ekuivalen Sisihan Harian</p>
                    <p class="mt-2 tabular-nums-mono text-2xl sm:text-3xl font-extrabold text-emerald-950" x-text="formatIDR(reverseGoalResult.requiredDaily)"></p>
                    <p class="mt-2 text-xs text-emerald-900">Memecah target jangka panjang menjadi komitmen arus kas harian yang terukur.</p>
                </div>

                <div class="sm:col-span-2 rounded-xl border border-ink-200 bg-ink-50 p-4 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="text-[11px] text-ink-500">Total Modal Pokok</p>
                        <p class="tabular-nums-mono text-sm font-extrabold text-ink-900" x-text="formatCompactIDR(reverseGoalResult.totalPrincipal)"></p>
                    </div>
                    <div>
                        <p class="text-[11px] text-ink-500">Kontribusi Bunga Berbunga</p>
                        <p class="tabular-nums-mono text-sm font-extrabold text-brand-700" x-text="`${formatCompactIDR(reverseGoalResult.totalInterest)} (${reverseGoalResult.interestSharePct}%)`"></p>
                    </div>
                    <button type="button" @click="monthlyBudget = reverseGoalResult.requiredMonthly; horizonYears = reverseYears; expectedReturnPct = reverseReturnPct; plannerMode = 'forward'" class="rounded-xl bg-ink-950 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-800 transition">
                        Terapkan ke Simulasi Forward
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="panel-card p-6 sm:p-7">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-5 space-y-3">
                <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Analisis Biaya Peluang (Opportunity Cost)</p>
                <h3 class="text-lg font-extrabold tracking-tight text-ink-950">Konverter Pengeluaran Gaya Hidup Harian</h3>
                <p class="text-xs text-ink-600 leading-relaxed">
                    Menghitung nilai masa depan dari pengeluaran harian rutin apabila dialokasikan ke instrumen indeks saham historis (acuan 11,5% p.a.).
                </p>
                <div>
                    <div class="flex justify-between text-xs mb-1.5">
                        <label class="font-bold text-ink-800">Pengeluaran Harian</label>
                        <span class="tabular-nums-mono font-bold text-ink-950" x-text="`${formatIDR(dailyCoffeeSpend)}/hari`"></span>
                    </div>
                    <input type="range" min="10000" max="150000" step="5000" x-model.number="dailyCoffeeSpend" class="range-slider">
                    <p class="mt-1.5 text-xs text-ink-600">Ekuivalen <strong class="tabular-nums-mono text-ink-950" x-text="formatIDR(latteFactorResult.monthly)"></strong> per bulan.</p>
                </div>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="rounded-xl border border-ink-200 bg-ink-50/70 p-4">
                    <p class="text-xs font-semibold text-ink-500">Horison 10 Tahun</p>
                    <p class="mt-1.5 tabular-nums-mono text-xl font-extrabold text-ink-950" x-text="formatCompactIDR(latteFactorResult.fv10)"></p>
                    <p class="mt-1 text-[11px] text-ink-500">Cadangan modal produktif awal</p>
                </div>
                <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4">
                    <p class="text-xs font-semibold text-emerald-900">Horison 20 Tahun</p>
                    <p class="mt-1.5 tabular-nums-mono text-xl font-extrabold text-emerald-950" x-text="formatCompactIDR(latteFactorResult.fv20)"></p>
                    <p class="mt-1 text-[11px] text-emerald-800">Fase akselerasi bunga berbunga</p>
                </div>
                <div class="rounded-xl bg-ink-950 text-white p-4">
                    <p class="text-xs font-semibold text-brand-300">Horison 30 Tahun</p>
                    <p class="mt-1.5 tabular-nums-mono text-xl font-extrabold text-white" x-text="formatCompactIDR(latteFactorResult.fv30)"></p>
                    <p class="mt-1 text-[11px] text-ink-400" x-text="`Dari pokok ${formatCompactIDR(latteFactorResult.principal30)}`"></p>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-between pt-2 border-t border-ink-100">
            <button type="button" @click="setStage('profiler')" class="rounded-xl border border-ink-300 bg-white px-4 py-2 text-xs font-semibold text-ink-800 hover:bg-ink-100 transition">&larr; Kembali ke Profiler</button>
            <button type="button" @click="setStage('shield')" class="rounded-xl bg-ink-950 px-5 py-2.5 text-xs sm:text-sm font-semibold text-white shadow-sm hover:bg-brand-800 transition">Lanjut: Perisai Anti-FOMO &amp; Krisis &rarr;</button>
        </div>
    </div>
</div>

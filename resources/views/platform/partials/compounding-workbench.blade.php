<section id="kalkulator" class="scroll-mt-24 space-y-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-slate-200/80 pb-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#0F3D3E]">Langkah 2 &bull; Kalkulator Masa Depan</p>
            <h2 class="mt-0.5 font-sans text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">Hitung Pertumbuhan Tabunganmu</h2>
            <p class="mt-1 text-sm text-slate-600">Compounding = bunga berbunga saat keuntungan ikut menghasilkan keuntungan baru.</p>
        </div>

        <div class="grid grid-cols-1 sm:inline-flex rounded-xl border border-slate-200 bg-white p-1 gap-1 shrink-0">
            <button type="button" @click="plannerMode = 'forward'" class="h-10 rounded-lg px-4 text-sm font-semibold transition" :class="plannerMode === 'forward' ? 'bg-[#0F3D3E] text-white' : 'text-slate-600 hover:text-slate-900'">
                Jika Saya Rutin Menabung (DCA)
            </button>
            <button type="button" @click="plannerMode = 'reverse'" class="h-10 rounded-lg px-4 text-sm font-semibold transition" :class="plannerMode === 'reverse' ? 'bg-[#0F3D3E] text-white' : 'text-slate-600 hover:text-slate-900'">
                Hitung Target Dana Pensiun
            </button>
        </div>
    </div>

    <div x-show="plannerMode === 'forward'" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-5 wealth-panel p-6 space-y-5">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                <span class="text-sm font-semibold text-slate-900">Atur Angka</span>
                <div class="flex gap-1.5">
                    <button type="button" @click="compoundingStep = 1" class="rounded-md px-2.5 py-1 text-xs font-semibold transition" :class="compoundingStep === 1 ? 'bg-[#0F3D3E] text-white' : 'bg-slate-100 text-slate-600'">1. Setoran</button>
                    <button type="button" @click="compoundingStep = 2" class="rounded-md px-2.5 py-1 text-xs font-semibold transition" :class="compoundingStep === 2 ? 'bg-[#0F3D3E] text-white' : 'bg-slate-100 text-slate-600'">2. Target</button>
                    <button type="button" @click="compoundingStep = 3" class="rounded-md px-2.5 py-1 text-xs font-semibold transition" :class="compoundingStep === 3 ? 'bg-[#0F3D3E] text-white' : 'bg-slate-100 text-slate-600'">3. Jajan</button>
                </div>
            </div>

            <div x-show="compoundingStep === 1" class="space-y-4">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="calc-budget-text" class="text-sm font-medium text-slate-800">Tabungan per Bulan (DCA)</label>
                        <span class="num-tabular text-sm font-bold text-[#0F3D3E]" x-text="formatIDR(monthlyBudget)"></span>
                    </div>
                    <p class="mb-2 text-xs text-slate-500">Menabung nominal tetap rutin tiap bulan.</p>
                    <div class="relative mb-2.5">
                        <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-500">Rp</span>
                        <input id="calc-budget-text" type="text" inputmode="numeric"
                               x-effect="if (document.activeElement !== $el) $el.value = formatThousands(monthlyBudget)"
                               @focus="$el.value = monthlyBudget ? String(monthlyBudget) : ''; $el.select()"
                               @input="updateRawBudget($event.target.value)"
                               @blur="normalizeBudget(); $el.value = formatThousands(monthlyBudget)"
                               class="wealth-input num-tabular pl-10 font-semibold">
                    </div>
                    <input type="range" min="100000" max="20000000" step="100000" x-model.number="monthlyBudget" class="range-slider">
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        <button type="button" @click="monthlyBudget = 100000" class="wealth-chip num-tabular">Rp 100 rb</button>
                        <button type="button" @click="monthlyBudget = 500000" class="wealth-chip num-tabular">Rp 500 rb</button>
                        <button type="button" @click="monthlyBudget = 1000000" class="wealth-chip num-tabular">Rp 1 jt</button>
                        <button type="button" @click="monthlyBudget = 3000000" class="wealth-chip num-tabular">Rp 3 jt</button>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="calc-stepup" class="text-sm font-medium text-slate-800">Kenaikan Tahunan (Step-Up)</label>
                        <span class="num-tabular text-sm font-bold text-[#0F3D3E]" x-text="`${stepUpRatePct}% / thn`"></span>
                    </div>
                    <p class="mb-2 text-xs text-slate-500">Tabungan naik bertahap seiring gaji naik.</p>
                    <input id="calc-stepup" type="range" min="0" max="15" step="1" x-model.number="stepUpRatePct" class="range-slider">
                </div>

                <div class="flex justify-end pt-1">
                    <button type="button" @click="compoundingStep = 2" class="wealth-btn-primary">Atur Durasi &amp; Target &rarr;</button>
                </div>
            </div>

            <div x-show="compoundingStep === 2" class="space-y-4">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="calc-horizon" class="text-sm font-medium text-slate-800">Lama Menabung</label>
                        <span class="num-tabular text-sm font-bold text-[#0F3D3E]" x-text="`${horizonYears} Tahun`"></span>
                    </div>
                    <input id="calc-horizon" type="range" min="1" max="50" step="1" x-model.number="horizonYears" class="range-slider">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="calc-return" class="text-sm font-medium text-slate-800">Hasil per Tahun (CAGR)</label>
                        <span class="num-tabular text-sm font-bold" :class="expectedReturnPct > 15 ? 'text-[#DC2626]' : 'text-[#059669]'" x-text="`${Number(expectedReturnPct).toFixed(1).replace('.', ',')}%`"></span>
                    </div>
                    <p class="mb-2 text-xs text-slate-500">CAGR = rata-rata pertumbuhan per tahun.</p>
                    <input id="calc-return" type="range" min="3" max="25" step="0.1" x-model.number="expectedReturnPct" class="range-slider">
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        <button type="button" @click="expectedReturnPct = allocationProfile.weightedCagr" class="wealth-chip num-tabular text-xs" x-text="`Profil ${allocationProfile.weightedCagr.toFixed(1).replace('.', ',')}%`"></button>
                        <button type="button" @click="expectedReturnPct = assetBenchmarks.RDPU" class="wealth-chip num-tabular text-xs" x-text="`RDPU ${assetBenchmarks.RDPU.toFixed(1).replace('.', ',')}%`"></button>
                        <button type="button" @click="expectedReturnPct = assetBenchmarks.SBN" class="wealth-chip num-tabular text-xs" x-text="`SBN ${assetBenchmarks.SBN.toFixed(1).replace('.', ',')}%`"></button>
                        <button type="button" @click="expectedReturnPct = assetBenchmarks.GOLD" class="wealth-chip num-tabular text-xs" x-text="`Emas ${assetBenchmarks.GOLD.toFixed(1).replace('.', ',')}%`"></button>
                        <button type="button" @click="expectedReturnPct = assetBenchmarks.INDEX_STOCK" class="wealth-chip num-tabular text-xs" x-text="`Indeks ${assetBenchmarks.INDEX_STOCK.toFixed(1).replace('.', ',')}%`"></button>
                    </div>
                </div>

                <div>
                    <label for="calc-target-text" class="block text-sm font-medium text-slate-800 mb-1.5">Target Dana Pensiun</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-500">Rp</span>
                        <input id="calc-target-text" type="text" inputmode="numeric"
                               x-effect="if (document.activeElement !== $el) $el.value = formatThousands(targetFutureValue)"
                               @focus="$el.value = targetFutureValue ? String(targetFutureValue) : ''; $el.select()"
                               @input="updateRawTarget($event.target.value)"
                               @blur="normalizeTarget(); $el.value = formatThousands(targetFutureValue)"
                               class="wealth-input num-tabular pl-10 font-semibold">
                    </div>
                </div>

                <div class="flex justify-between pt-1">
                    <button type="button" @click="compoundingStep = 1" class="wealth-btn-secondary">&larr; Kembali</button>
                    <button type="button" @click="compoundingStep = 3" class="wealth-btn-primary">Cek Jajan Harian &rarr;</button>
                </div>
            </div>

            <div x-show="compoundingStep === 3" class="space-y-4">
                <div>
                    <div class="flex justify-between text-sm mb-1.5">
                        <label for="latte-range" class="font-medium text-slate-800">Uang Kopi / Jajan Harian</label>
                        <span class="num-tabular font-bold text-slate-900" x-text="formatIDR(dailyCoffeeSpend)"></span>
                    </div>
                    <input id="latte-range" type="range" min="10000" max="150000" step="5000" x-model.number="dailyCoffeeSpend" class="range-slider">
                    <p class="mt-1 text-xs text-slate-500">Setara <strong class="num-tabular text-slate-800" x-text="formatIDR(latteFactorResult.monthly)"></strong>/bulan di Indeks (<span class="num-tabular" x-text="`${assetBenchmarks.INDEX_STOCK.toFixed(1).replace('.', ',')}%`"></span>/thn).</p>
                </div>

                <div class="divide-y divide-slate-200 border-t border-slate-200 text-sm num-tabular">
                    <div class="flex justify-between py-2"><span class="text-slate-600">10 Tahun:</span><strong class="text-slate-900" x-text="formatCompactIDR(latteFactorResult.fv10)"></strong></div>
                    <div class="flex justify-between py-2"><span class="text-slate-600">20 Tahun:</span><strong class="text-[#059669]" x-text="formatCompactIDR(latteFactorResult.fv20)"></strong></div>
                    <div class="flex justify-between py-2"><span class="text-slate-600">30 Tahun:</span><strong class="text-[#0F3D3E]" x-text="formatCompactIDR(latteFactorResult.fv30)"></strong></div>
                </div>

                <div class="flex justify-between pt-1">
                    <button type="button" @click="compoundingStep = 2" class="wealth-btn-secondary">&larr; Kembali</button>
                    <button type="button" @click="monthlyBudget = latteFactorResult.monthly; compoundingStep = 1" class="wealth-btn-primary">Pakai Nominal Ini</button>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 space-y-4">
            <div class="rounded-lg border px-4 py-3 flex items-start gap-3 text-sm"
                 :class="realityCheck.status === 'danger' ? 'border-red-300 bg-red-50 text-red-900' : (realityCheck.status === 'warning' ? 'border-amber-300 bg-amber-50 text-amber-900' : 'border-emerald-200 bg-[#ecfdf5] text-[#065f46]')">
                <svg class="h-5 w-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                <div>
                    <p class="font-semibold" x-text="realityCheck.zoneLabel"></p>
                    <p class="text-xs text-slate-700" x-text="realityCheck.message"></p>
                </div>
            </div>

            <div class="wealth-panel p-6 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 border-b border-slate-200 pb-4">
                    <div>
                        <p class="text-xs text-slate-500">Modal Sendiri</p>
                        <p class="mt-0.5 num-tabular text-lg font-bold text-[#0F3D3E]" x-text="formatCompactIDR(forwardSimulation.finalPrincipal)"></p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Hasil Akhir</p>
                        <p class="mt-0.5 num-tabular text-lg font-bold text-[#059669]" x-text="formatCompactIDR(forwardSimulation.finalNominal)"></p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Setelah Inflasi 4,5%</p>
                        <p class="mt-0.5 num-tabular text-lg font-bold text-[#DC2626]" x-text="formatCompactIDR(forwardSimulation.finalReal)"></p>
                    </div>
                </div>

                <div class="h-64 relative">
                    <canvas x-ref="forwardChart"></canvas>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 rounded-xl bg-[#F8FAFB] border border-slate-200/80 p-3 text-xs num-tabular">
                    <div>
                        <p class="text-slate-500">Konservatif (<span x-text="`${forwardSimulation.conservativePct}%`"></span>)</p>
                        <p class="mt-0.5 font-bold text-slate-700" x-text="formatCompactIDR(forwardSimulation.conservativeNominal)"></p>
                    </div>
                    <div class="border-y sm:border-y-0 sm:border-x border-slate-200 py-2 sm:py-0 sm:px-2.5">
                        <p class="text-[#0F3D3E] font-semibold">Target Utama (<span x-text="`${Number(expectedReturnPct).toFixed(1)}%`"></span>)</p>
                        <p class="mt-0.5 font-bold text-[#059669]" x-text="formatCompactIDR(forwardSimulation.finalNominal)"></p>
                    </div>
                    <div class="sm:pl-1">
                        <p class="text-slate-500">Optimis (<span x-text="`${forwardSimulation.optimisticPct}%`"></span>)</p>
                        <p class="mt-0.5 font-bold text-[#0F3D3E]" x-text="formatCompactIDR(forwardSimulation.optimisticNominal)"></p>
                    </div>
                </div>

                <div class="insight-box space-y-3">
                    <p class="text-sm font-medium text-slate-800" x-text="forwardInsightText"></p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 border-t border-slate-200 pt-3">
                        <div class="rounded-lg border border-emerald-200 bg-white p-3">
                            <p class="text-xs font-semibold text-[#059669]">Gaji Pensiun (Aturan 4%/thn)</p>
                            <p class="mt-0.5 num-tabular text-base font-bold text-slate-900" x-text="`${formatIDR(forwardSimulation.safeMonthlyIncomeReal)} / bln`"></p>
                            <p class="text-xs text-slate-500">Setara daya beli hari ini</p>
                        </div>

                        <div class="rounded-lg border border-amber-200 bg-white p-3" x-show="horizonYears > 5">
                            <p class="text-xs font-semibold text-[#D97706]">Harga Menunda 5 Tahun</p>
                            <p class="mt-0.5 num-tabular text-base font-bold text-[#DC2626]" x-text="`-${formatCompactIDR(forwardSimulation.costOfWaiting5Y)}`"></p>
                            <p class="text-xs text-slate-500">Potensi hasil yang hilang</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div x-show="plannerMode === 'reverse'" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-5 wealth-panel p-6 space-y-4">
            <h3 class="font-sans text-lg font-bold text-slate-900">Hitung Mundur dari Target</h3>
            <div>
                <label for="rev-target-text" class="block text-sm font-medium text-slate-800 mb-1.5">Target Dana Akhir</label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-500">Rp</span>
                    <input id="rev-target-text" type="text" inputmode="numeric"
                           x-effect="if (document.activeElement !== $el) $el.value = formatThousands(targetFutureValue)"
                           @focus="$el.value = targetFutureValue ? String(targetFutureValue) : ''; $el.select()"
                           @input="updateRawTarget($event.target.value)"
                           @blur="normalizeTarget(); $el.value = formatThousands(targetFutureValue)"
                           class="wealth-input num-tabular pl-10 font-semibold">
                </div>
                <div class="mt-2 flex flex-wrap gap-1.5">
                    <button type="button" @click="targetFutureValue = 1000000000" class="wealth-chip num-tabular">Rp 1 Miliar</button>
                    <button type="button" @click="targetFutureValue = 3000000000" class="wealth-chip num-tabular">Rp 3 Miliar</button>
                    <button type="button" @click="targetFutureValue = 5000000000" class="wealth-chip num-tabular">Rp 5 Miliar</button>
                </div>
            </div>

            <div>
                <div class="flex justify-between text-sm mb-1">
                    <label for="rev-years" class="font-medium text-slate-800">Jangka Waktu</label>
                    <span class="num-tabular font-bold text-[#0F3D3E]" x-text="`${reverseYears} Tahun`"></span>
                </div>
                <input id="rev-years" type="range" min="1" max="50" step="1" x-model.number="reverseYears" class="range-slider">
            </div>

            <div>
                <div class="flex justify-between text-sm mb-1">
                    <label for="rev-return" class="font-medium text-slate-800">Hasil Tahunan</label>
                    <span class="num-tabular font-bold text-[#059669]" x-text="`${Number(reverseReturnPct).toFixed(1).replace('.', ',')}%`"></span>
                </div>
                <input id="rev-return" type="range" min="4" max="15" step="0.1" x-model.number="reverseReturnPct" class="range-slider">
            </div>
        </div>

        <div class="lg:col-span-7 wealth-panel p-6 space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="rounded-lg bg-[#0F3D3E] p-4 text-white">
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-200">Sisihkan per Bulan</p>
                    <p class="mt-1 num-tabular text-2xl font-bold" x-text="formatIDR(reverseGoalResult.requiredMonthly)"></p>
                </div>
                <div class="rounded-lg border border-emerald-200 bg-[#ecfdf5] p-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#065f46]">Ekuivalen per Hari</p>
                    <p class="mt-1 num-tabular text-2xl font-bold text-[#065f46]" x-text="formatIDR(reverseGoalResult.requiredDaily)"></p>
                </div>
            </div>

            <div class="wealth-subpanel p-4 space-y-2">
                <div class="flex justify-between text-xs font-semibold text-slate-700">
                    <span>Asal Dana Akhir</span>
                    <span class="num-tabular" x-text="`Bunga Berbunga: ${reverseGoalResult.interestSharePct}%`"></span>
                </div>
                <div class="flex h-4 w-full overflow-hidden rounded-md border border-slate-200">
                    <div class="bg-[#0F3D3E]" :style="`width: ${reverseGoalResult.principalSharePct}%`"></div>
                    <div class="bg-[#059669]" :style="`width: ${reverseGoalResult.interestShareNum}%`"></div>
                </div>
                <div class="flex flex-wrap justify-between gap-2 text-xs text-slate-700 num-tabular">
                    <span>Modal Sendiri: <strong x-text="formatCompactIDR(reverseGoalResult.totalPrincipal)"></strong></span>
                    <span>Bunga Berbunga: <strong x-text="formatCompactIDR(reverseGoalResult.totalInterest)"></strong></span>
                </div>
            </div>

            <div class="insight-box space-y-1.5">
                <p class="text-sm font-medium text-slate-800" x-text="reverseInsightText"></p>
                <p x-show="reverseYears > 5" class="text-xs font-medium text-[#D97706]">
                    Jika menunda 5 tahun, setoran wajib naik menjadi <strong class="num-tabular text-slate-900" x-text="`${formatIDR(reverseGoalResult.requiredMonthlyDelayed5Y)}/bln`"></strong>.
                </p>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <button type="button" @click="setModule('profil')" class="wealth-btn-secondary">
                    &larr; Cek Profil
                </button>
                <div class="flex flex-wrap gap-2">
                    <button type="button" @click="monthlyBudget = reverseGoalResult.requiredMonthly; horizonYears = reverseYears; expectedReturnPct = reverseReturnPct; plannerMode = 'forward'" class="wealth-btn-primary">
                        Lihat Grafiknya
                    </button>
                    <button type="button" @click="setModule('antifomo')" class="wealth-btn-secondary">
                        Lanjut: Anti-FOMO &rarr;
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3" x-show="plannerMode === 'forward'">
        <div class="flex flex-wrap gap-2">
            <button type="button" @click="setModule('profil')" class="wealth-btn-secondary">
                &larr; Cek Profil
            </button>
            <button type="button" @click="showHistoricalTable = !showHistoricalTable" class="wealth-btn-secondary">
                <span x-text="showHistoricalTable ? 'Tutup Tabel Data 20 Tahun' : 'Sumber Data 20 Tahun (Termasuk Emas)'"></span>
            </button>
        </div>
        <button type="button" @click="setModule('antifomo')" class="wealth-btn-primary">
            Lanjut: Anti-FOMO &rarr;
        </button>
    </div>

    <div x-show="showHistoricalTable" x-transition class="wealth-panel p-5 space-y-3">
        <h3 class="font-sans text-base font-bold text-slate-900">Data Acuan Historis 20 Tahun (Lokal Tanpa API)</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-xs uppercase text-slate-500">
                        <th class="py-2 pr-3">Kelas Aset</th>
                        <th class="py-2 px-3">Imbal Hasil</th>
                        <th class="py-2 px-3">Risiko</th>
                        <th class="py-2 pl-3">Basis Rujukan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <template x-for="asset in assetClasses" :key="asset.code">
                        <tr>
                            <td class="py-2 pr-3 font-semibold text-slate-900" x-text="asset.name"></td>
                            <td class="py-2 px-3 num-tabular font-bold text-[#059669]" x-text="`${asset.historical_return_min.toFixed(1)}% – ${asset.historical_return_max.toFixed(1)}%`"></td>
                            <td class="py-2 px-3 text-xs font-semibold text-slate-700" x-text="asset.volatility_level"></td>
                            <td class="py-2 pl-3 text-xs text-slate-600" x-text="asset.historical_basis"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</section>

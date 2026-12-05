<section id="anti-fomo" class="scroll-mt-24 space-y-8">
    <div class="border-b border-slate-200 pb-4">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E]">Langkah 3 &bull; Anti-FOMO &amp; Uji Harga Wajar</p>
        <h2 class="mt-0.5 font-serif text-3xl font-semibold tracking-tight text-slate-900">Hindari Barang Impulsif, Saham Gorengan &amp; Penipuan</h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-5 wealth-panel p-6 space-y-4">
            <h3 class="font-serif text-xl font-semibold text-slate-900">Aset Produktif vs. Barang Konsumtif</h3>

            <div>
                <label for="cons-name" class="block text-sm font-medium text-slate-800 mb-1.5">Barang Pilihan</label>
                <input id="cons-name" type="text" x-model="consumptiveName" class="wealth-input">
                <div class="mt-2 flex flex-wrap gap-1.5">
                    <button type="button" @click="consumptiveName = 'Gawai Flagship Terbaru'; consumptiveAmount = 20000000; depreciationRatePct = 20" class="wealth-chip">Gawai Rp 20 jt</button>
                    <button type="button" @click="consumptiveName = 'Motor Hobi / Modifikasi'; consumptiveAmount = 45000000; depreciationRatePct = 15" class="wealth-chip">Motor Rp 45 jt</button>
                    <button type="button" @click="consumptiveName = 'Liburan Tren Media Sosial'; consumptiveAmount = 15000000; depreciationRatePct = 55" class="wealth-chip">Liburan Rp 15 jt</button>
                </div>
            </div>

            <div>
                <div class="flex justify-between text-sm mb-1.5">
                    <label for="cons-amount" class="font-medium text-slate-800">Harga Hari Ini</label>
                    <span class="num-tabular font-bold text-slate-900" x-text="formatIDR(consumptiveAmount)"></span>
                </div>
                <div class="relative mb-2">
                    <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-500">Rp</span>
                    <input id="cons-amount" type="text" inputmode="numeric"
                           x-effect="if (document.activeElement !== $el) $el.value = formatThousands(consumptiveAmount)"
                           @focus="$el.value = consumptiveAmount ? String(consumptiveAmount) : ''; $el.select()"
                           @input="updateRawConsumptive($event.target.value)"
                           @blur="normalizeConsumptive(); $el.value = formatThousands(consumptiveAmount)"
                           class="wealth-input num-tabular pl-10 font-semibold">
                </div>
                <input type="range" min="2000000" max="100000000" step="1000000" x-model.number="consumptiveAmount" class="range-slider">
            </div>

            <div class="flex items-center justify-between gap-3 pt-1">
                <span class="text-sm font-medium text-slate-800">Durasi Perbandingan:</span>
                <div class="inline-flex rounded-lg border border-slate-200 bg-slate-100 p-1">
                    <button type="button" @click="consumptiveYears = 5" class="rounded-md px-3 py-1 text-xs font-semibold transition" :class="consumptiveYears === 5 ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600'">5 Thn</button>
                    <button type="button" @click="consumptiveYears = 20" class="rounded-md px-3 py-1 text-xs font-semibold transition" :class="consumptiveYears === 20 ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600'">20 Thn</button>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 wealth-panel p-6 space-y-4">
            <div class="grid grid-cols-2 gap-4 border-b border-slate-200 pb-3">
                <div>
                    <p class="text-xs text-slate-500">Nilai Barang (<span x-text="assetVsLiability.years"></span> Thn)</p>
                    <p class="mt-0.5 num-tabular text-lg font-bold text-[#DC2626]" x-text="formatCompactIDR(assetVsLiability.endLiability)"></p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Jika Diinvestasikan (<span x-text="assetVsLiability.years"></span> Thn)</p>
                    <p class="mt-0.5 num-tabular text-lg font-bold text-[#059669]" x-text="formatCompactIDR(assetVsLiability.endAsset)"></p>
                </div>
            </div>

            <div class="h-56 relative">
                <canvas x-ref="assetVsLiabilityChart"></canvas>
            </div>

            <div class="insight-box py-3">
                <p class="text-sm font-medium text-slate-800" x-text="assetVsLiabilityInsightText"></p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-7 wealth-panel p-6 space-y-5">
            <div>
                <h3 class="font-serif text-xl font-semibold text-slate-900">Uji Harga Wajar (Margin of Safety)</h3>
                <p class="mt-0.5 text-xs text-slate-600">
                    Diskon keamanan agar tidak rugi jika salah hitung &bull; <code class="font-mono bg-slate-100 px-1.5 py-0.5 rounded">((Nilai Wajar - Harga Beli) / Nilai Wajar) * 100%</code>
                </p>
            </div>

            <div class="wealth-subpanel p-3.5 space-y-2.5">
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                    <span class="font-semibold uppercase tracking-wider text-[#0F3D3E]">Hitung Cepat Nilai Wajar (EPS &times; PER)</span>
                    <span class="num-tabular font-bold text-slate-900" x-text="`Estimasi = ${formatIDR(estimatedFairValue)}`"></span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 items-end">
                    <div>
                        <label for="est-eps" class="block text-xs text-slate-600 mb-1">Laba per Lembar / EPS</label>
                        <input id="est-eps" type="number" min="1" step="10" x-model.number="estEps" class="wealth-input num-tabular text-sm">
                    </div>
                    <div>
                        <label for="est-per" class="block text-xs text-slate-600 mb-1">Kelipatan Wajar / PER (x)</label>
                        <input id="est-per" type="number" min="1" max="30" step="1" x-model.number="estFairPer" class="wealth-input num-tabular text-sm">
                    </div>
                    <button type="button" @click="applyEstimatedFairValue()" class="wealth-btn-secondary w-full text-xs">Pakai Nilai Ini</button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label for="mos-fair" class="block text-xs font-medium text-slate-700 mb-1">Nilai Wajar (Rp)</label>
                    <input id="mos-fair" type="number" min="1" step="50" x-model.number="mosFairValue" class="wealth-input num-tabular font-semibold">
                </div>
                <div>
                    <label for="mos-buy" class="block text-xs font-medium text-slate-700 mb-1">Harga Pasar (Rp)</label>
                    <input id="mos-buy" type="number" min="1" step="50" x-model.number="mosBuyPrice" class="wealth-input num-tabular font-semibold">
                </div>
                <div>
                    <label for="mos-down" class="block text-xs font-medium text-slate-700 mb-1">Batas Turun (Rp)</label>
                    <input id="mos-down" type="number" min="1" step="50" x-model.number="mosDownsidePrice" class="wealth-input num-tabular font-semibold">
                </div>
            </div>

            <div class="rounded-lg border p-3.5 space-y-1"
                 :class="marginOfSafetyResult.verdictTone === 'safe' ? 'border-emerald-300 bg-[#ecfdf5]' : (marginOfSafetyResult.verdictTone === 'warning' ? 'border-amber-300 bg-amber-50' : 'border-red-300 bg-red-50')">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-sm font-semibold text-slate-900">Margin of Safety: <strong class="num-tabular text-base" x-text="`${marginOfSafetyResult.mosPct}%`"></strong></span>
                    <span class="num-tabular text-xs font-semibold text-slate-800" x-text="`Risk : Reward = 1 : ${marginOfSafetyResult.rrRatio}`"></span>
                </div>
                <p class="text-xs font-medium text-slate-700" x-text="marginOfSafetyResult.verdict"></p>
            </div>

            <div class="border-t border-slate-200 pt-4 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-sm font-semibold text-slate-900">Studi Kasus BEI: Papan FCA vs. Bisnis Sehat</p>
                    <div class="flex gap-1.5">
                        <button type="button" @click="selectedCasePair = 0" class="rounded-md px-2.5 py-1 text-xs font-semibold" :class="selectedCasePair === 0 ? 'bg-[#0F3D3E] text-white' : 'bg-slate-100 text-slate-700'">Contoh 1</button>
                        <button type="button" @click="selectedCasePair = 1" class="rounded-md px-2.5 py-1 text-xs font-semibold" :class="selectedCasePair === 1 ? 'bg-[#0F3D3E] text-white' : 'bg-slate-100 text-slate-700'">Contoh 2</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5" x-show="activeCaseComparison.trap && activeCaseComparison.compounder">
                    <template x-if="activeCaseComparison.trap">
                        <div class="rounded-lg border border-red-200 bg-red-50/40 p-3.5 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-[11px] font-bold uppercase text-[#DC2626]">Jebakan FCA (Exit Liquidity)</span>
                                <button type="button" @click="loadCaseIntoMos(activeCaseComparison.trap)" class="text-xs font-semibold text-[#0F3D3E] hover:underline">Uji &uarr;</button>
                            </div>
                            <div class="text-xs text-slate-700 num-tabular space-y-1">
                                <p>Nilai Asli <strong x-text="formatIDR(activeCaseComparison.trap.fair_value_estimate)"></strong> vs Puncak <strong class="text-[#DC2626]" x-text="formatIDR(activeCaseComparison.trap.market_price_peak)"></strong></p>
                                <p class="font-semibold text-[#DC2626]" x-text="activeCaseComparison.trap.financial_outcome_metrics.three_year_outcome"></p>
                            </div>
                            <p x-show="showCaseDetail" class="text-xs text-slate-600" x-text="activeCaseComparison.trap.description"></p>
                        </div>
                    </template>

                    <template x-if="activeCaseComparison.compounder">
                        <div class="rounded-lg border border-emerald-200 bg-[#ecfdf5]/60 p-3.5 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-[11px] font-bold uppercase text-[#059669]">Bisnis Fundamental Sehat</span>
                                <button type="button" @click="loadCaseIntoMos(activeCaseComparison.compounder)" class="text-xs font-semibold text-[#0F3D3E] hover:underline">Uji &uarr;</button>
                            </div>
                            <div class="text-xs text-slate-700 num-tabular space-y-1">
                                <p>Nilai Asli <strong class="text-[#059669]" x-text="formatIDR(activeCaseComparison.compounder.fair_value_estimate)"></strong> vs Beli <strong x-text="formatIDR(activeCaseComparison.compounder.market_price_peak)"></strong></p>
                                <p class="font-semibold text-[#059669]" x-text="activeCaseComparison.compounder.financial_outcome_metrics.three_year_outcome"></p>
                            </div>
                            <p x-show="showCaseDetail" class="text-xs text-slate-600" x-text="activeCaseComparison.compounder.description"></p>
                        </div>
                    </template>
                </div>

                <button type="button" @click="showCaseDetail = !showCaseDetail" class="text-xs font-semibold text-[#0F3D3E] hover:underline">
                    <span x-text="showCaseDetail ? 'Sembunyikan Cerita Kasus' : 'Baca Latar Belakang Kasus'"></span>
                </button>
            </div>
        </div>

        <div class="lg:col-span-5 wealth-panel p-6 space-y-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#D97706]">Detektor Penawaran Aneh</p>
                <h3 class="mt-0.5 font-serif text-xl font-semibold text-slate-900">Cek Indikasi Skema Ponzi</h3>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="rf-pct" class="block text-xs font-medium text-slate-700 mb-1">Janji Untung (%)</label>
                    <input id="rf-pct" type="number" min="0" max="500" step="0.1" x-model.number="redFlagReturnPct" class="wealth-input num-tabular font-semibold">
                </div>
                <div>
                    <label for="rf-period" class="block text-xs font-medium text-slate-700 mb-1">Periode Cair</label>
                    <select id="rf-period" x-model="redFlagPeriod" class="wealth-input text-sm">
                        <option value="daily">Per Hari</option>
                        <option value="weekly">Per Minggu</option>
                        <option value="monthly">Per Bulan</option>
                        <option value="yearly">Per Tahun</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap gap-1.5">
                <button type="button" @click="redFlagReturnPct = 6.4; redFlagPeriod = 'yearly'; redFlagGuaranteed = false; redFlagReferralBonus = false" class="wealth-chip text-xs">SBN 6,4%/thn</button>
                <button type="button" @click="redFlagReturnPct = 3; redFlagPeriod = 'monthly'; redFlagGuaranteed = true; redFlagReferralBonus = false" class="wealth-chip text-xs">Janji 3%/bln</button>
                <button type="button" @click="redFlagReturnPct = 1; redFlagPeriod = 'daily'; redFlagGuaranteed = true; redFlagReferralBonus = true" class="wealth-chip text-xs">Bot 1%/hari</button>
            </div>

            <div class="space-y-2">
                <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" x-model="redFlagGuaranteed" class="h-4 w-4 rounded border-slate-300 text-[#D97706] focus:ring-[#D97706]">
                    Klaim "Pasti Untung / Tanpa Risiko"
                </label>
                <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" x-model="redFlagReferralBonus" class="h-4 w-4 rounded border-slate-300 text-[#D97706] focus:ring-[#D97706]">
                    Ada bonus mengajak teman
                </label>
            </div>

            <div class="rounded-lg border p-4 space-y-1"
                 :class="redFlagResult.status === 'danger' ? 'border-red-300 bg-red-50' : (redFlagResult.status === 'warning' ? 'border-amber-300 bg-amber-50' : 'border-emerald-200 bg-[#ecfdf5]')">
                <div class="flex items-center justify-between gap-2 text-xs">
                    <span class="font-bold uppercase" :class="redFlagResult.status === 'danger' ? 'text-[#DC2626]' : (redFlagResult.status === 'warning' ? 'text-[#D97706]' : 'text-[#059669]')">Hasil Cek</span>
                    <span class="num-tabular font-semibold text-slate-700" x-text="`~${redFlagResult.monthlyEquivalent}% / bln`"></span>
                </div>
                <p class="text-base font-bold text-slate-900" x-text="redFlagResult.level"></p>
                <p class="text-xs text-slate-700 leading-relaxed" x-text="redFlagResult.detail"></p>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap justify-between gap-3">
        <button type="button" @click="setModule('kalkulator')" class="wealth-btn-secondary">&larr; Kembali</button>
        <button type="button" @click="setModule('krisis')" class="wealth-btn-primary">Lanjut: Uji Krisis 30–50 Tahun &rarr;</button>
    </div>
</section>

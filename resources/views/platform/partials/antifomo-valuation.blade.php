<section id="anti-fomo" class="scroll-mt-24 space-y-8">
    <div class="border-b border-slate-200 pb-5 max-w-3xl">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E]">Langkah 3 &bull; Perisai Anti-FOMO &amp; Uji Harga Wajar</p>
        <h2 class="mt-1 font-serif text-3xl font-semibold tracking-tight text-slate-900">Lindungi Uangmu dari Pembelian Impulsif &amp; Saham Gorengan</h2>
        <p class="mt-2 text-base text-slate-600">
            Bandingkan pembelian barang gaya hidup hari ini dengan nilainya jika diinvestasikan, lalu pelajari cara menilai harga wajar bisnis sebelum membeli.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-5 wealth-panel p-6 space-y-5">
            <div>
                <h3 class="font-serif text-xl font-semibold text-slate-900">Aset Produktif vs. Barang Konsumtif</h3>
                <p class="mt-1 text-sm text-slate-600">Barang konsumtif menyusut nilainya tiap tahun, sedangkan aset produktif tumbuh berlipat ganda.</p>
            </div>

            <div>
                <label for="cons-name" class="block text-sm font-medium text-slate-800 mb-1.5">Barang yang Ingin Dibeli</label>
                <input id="cons-name" type="text" x-model="consumptiveName" class="wealth-input">
                <div class="mt-2 flex flex-wrap gap-1.5">
                    <button type="button" @click="consumptiveName = 'Gawai Flagship Terbaru'; consumptiveAmount = 20000000; depreciationRatePct = 20" class="wealth-chip">Gawai Rp 20 jt</button>
                    <button type="button" @click="consumptiveName = 'Motor Hobi / Modifikasi'; consumptiveAmount = 45000000; depreciationRatePct = 15" class="wealth-chip">Motor Rp 45 jt</button>
                    <button type="button" @click="consumptiveName = 'Liburan Tren Media Sosial'; consumptiveAmount = 15000000; depreciationRatePct = 55" class="wealth-chip">Liburan Rp 15 jt</button>
                </div>
            </div>

            <div>
                <div class="flex justify-between text-sm mb-1.5">
                    <label for="cons-amount" class="font-medium text-slate-800">Harga Barang Hari Ini</label>
                    <span class="num-tabular font-bold text-slate-900" x-text="formatIDR(consumptiveAmount)"></span>
                </div>
                <div class="relative mb-2.5">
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

            <div class="flex items-center justify-between gap-3">
                <span class="text-sm font-medium text-slate-800">Jangka Waktu Perbandingan:</span>
                <div class="inline-flex rounded-lg border border-slate-200 bg-slate-100 p-1">
                    <button type="button" @click="consumptiveYears = 5" class="rounded-md px-3 py-1.5 text-xs font-semibold transition" :class="consumptiveYears === 5 ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600'">5 Tahun</button>
                    <button type="button" @click="consumptiveYears = 20" class="rounded-md px-3 py-1.5 text-xs font-semibold transition" :class="consumptiveYears === 20 ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600'">20 Tahun</button>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 wealth-panel p-6 space-y-5">
            <div class="grid grid-cols-2 gap-4 border-b border-slate-200 pb-4">
                <div>
                    <p class="text-xs font-medium text-slate-500">Sisa Nilai Barang (<span x-text="assetVsLiability.years"></span> Thn)</p>
                    <p class="mt-1 num-tabular text-xl font-bold text-[#DC2626]" x-text="formatCompactIDR(assetVsLiability.endLiability)"></p>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500">Jika Diinvestasikan (<span x-text="assetVsLiability.years"></span> Thn)</p>
                    <p class="mt-1 num-tabular text-xl font-bold text-[#059669]" x-text="formatCompactIDR(assetVsLiability.endAsset)"></p>
                </div>
            </div>

            <div class="h-64 relative">
                <canvas x-ref="assetVsLiabilityChart"></canvas>
            </div>

            <div class="insight-box">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E] mb-1">Kesimpulan Perbandingan</p>
                <p x-text="assetVsLiabilityInsightText"></p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-7 wealth-panel p-6 space-y-6">
            <div>
                <h3 class="font-serif text-2xl font-semibold text-slate-900">Uji Harga Wajar (Margin of Safety)</h3>
                <p class="mt-1 text-sm text-slate-600">
                    <strong>Margin of Safety</strong> = Diskon keamanan agar tidak rugi jika salah hitung. Rumus: <code class="font-mono text-xs bg-slate-100 px-1.5 py-0.5 rounded">((Nilai Wajar - Harga Beli) / Nilai Wajar) * 100%</code>
                </p>
            </div>

            <div class="wealth-subpanel p-4 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E]">Bingung Cari Nilai Wajar? Hitung Cepat (EPS &times; PER Wajar)</p>
                    <span class="num-tabular text-xs font-bold text-slate-900" x-text="`Estimasi = ${formatIDR(estimatedFairValue)}`"></span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 items-end">
                    <div>
                        <label for="est-eps" class="block text-xs font-medium text-slate-700 mb-1">Laba Bersih per Lembar / EPS (Rp)</label>
                        <input id="est-eps" type="number" min="1" step="10" x-model.number="estEps" class="wealth-input num-tabular text-sm">
                    </div>
                    <div>
                        <label for="est-per" class="block text-xs font-medium text-slate-700 mb-1">Kelipatan Wajar / PER (x)</label>
                        <input id="est-per" type="number" min="1" max="30" step="1" x-model.number="estFairPer" class="wealth-input num-tabular text-sm">
                    </div>
                    <button type="button" @click="applyEstimatedFairValue()" class="wealth-btn-secondary w-full text-xs">
                        Pakai Nilai Wajar Ini
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="mos-fair" class="block text-sm font-medium text-slate-800 mb-1.5">Nilai Wajar Bisnis (Rp)</label>
                    <input id="mos-fair" type="number" min="1" step="50" x-model.number="mosFairValue" class="wealth-input num-tabular font-semibold">
                </div>
                <div>
                    <label for="mos-buy" class="block text-sm font-medium text-slate-800 mb-1.5">Harga Beli Pasar (Rp)</label>
                    <input id="mos-buy" type="number" min="1" step="50" x-model.number="mosBuyPrice" class="wealth-input num-tabular font-semibold">
                </div>
                <div>
                    <label for="mos-down" class="block text-sm font-medium text-slate-800 mb-1.5">Batas Risiko Turun (Rp)</label>
                    <input id="mos-down" type="number" min="1" step="50" x-model.number="mosDownsidePrice" class="wealth-input num-tabular font-semibold">
                </div>
            </div>

            <div class="rounded-lg border p-4 space-y-2"
                 :class="marginOfSafetyResult.verdictTone === 'safe' ? 'border-emerald-300 bg-[#ecfdf5]' : (marginOfSafetyResult.verdictTone === 'warning' ? 'border-amber-300 bg-amber-50' : 'border-red-300 bg-red-50')">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-sm font-semibold text-slate-900">Diskon Keamanan (Margin of Safety): <strong class="num-tabular text-lg" x-text="`${marginOfSafetyResult.mosPct}%`"></strong></span>
                    <span class="num-tabular text-sm font-semibold text-slate-800" x-text="`Risk : Reward = 1 : ${marginOfSafetyResult.rrRatio}`"></span>
                </div>
                <p class="text-sm font-medium text-slate-800" x-text="marginOfSafetyResult.verdict"></p>
            </div>

            <div class="border-t border-slate-200 pt-5 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="text-base font-semibold text-slate-900">Studi Kasus Anonim BEI: Saham Viral (FCA) vs. Bisnis Sehat</p>
                        <p class="text-xs text-slate-500">Exit Liquidity = Kondisi saat pembeli pemula terjebak membeli di harga puncak tanpa ada pembeli lanjutan.</p>
                    </div>
                    <div class="flex gap-1.5">
                        <button type="button" @click="selectedCasePair = 0" class="rounded-md px-3 py-1.5 text-xs font-semibold transition" :class="selectedCasePair === 0 ? 'bg-[#0F3D3E] text-white' : 'bg-slate-100 text-slate-700'">Contoh 1</button>
                        <button type="button" @click="selectedCasePair = 1" class="rounded-md px-3 py-1.5 text-xs font-semibold transition" :class="selectedCasePair === 1 ? 'bg-[#0F3D3E] text-white' : 'bg-slate-100 text-slate-700'">Contoh 2</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4" x-show="activeCaseComparison.trap && activeCaseComparison.compounder">
                    <template x-if="activeCaseComparison.trap">
                        <div class="rounded-lg border border-red-200 bg-red-50/40 p-4 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold uppercase tracking-wider text-[#DC2626]">Zona Bahaya: Papan FCA</span>
                                <button type="button" @click="loadCaseIntoMos(activeCaseComparison.trap)" class="text-xs font-semibold text-[#0F3D3E] hover:underline">Uji Angkanya &uarr;</button>
                            </div>
                            <h4 class="text-sm font-bold text-slate-900" x-text="activeCaseComparison.trap.title"></h4>
                            <p class="text-xs text-slate-600 leading-relaxed" x-text="activeCaseComparison.trap.description"></p>
                            <div class="border-t border-red-200 pt-2 text-xs text-slate-700 num-tabular space-y-1">
                                <p>Nilai Asli: <strong x-text="formatIDR(activeCaseComparison.trap.fair_value_estimate)"></strong> &bull; Harga Puncak: <strong class="text-[#DC2626]" x-text="formatIDR(activeCaseComparison.trap.market_price_peak)"></strong></p>
                                <p class="font-semibold text-[#DC2626]" x-text="activeCaseComparison.trap.financial_outcome_metrics.fca_status"></p>
                            </div>
                        </div>
                    </template>

                    <template x-if="activeCaseComparison.compounder">
                        <div class="rounded-lg border border-emerald-200 bg-[#ecfdf5]/60 p-4 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold uppercase tracking-wider text-[#059669]">Zona Aman: Bisnis Sehat</span>
                                <button type="button" @click="loadCaseIntoMos(activeCaseComparison.compounder)" class="text-xs font-semibold text-[#0F3D3E] hover:underline">Uji Angkanya &uarr;</button>
                            </div>
                            <h4 class="text-sm font-bold text-slate-900" x-text="activeCaseComparison.compounder.title"></h4>
                            <p class="text-xs text-slate-600 leading-relaxed" x-text="activeCaseComparison.compounder.description"></p>
                            <div class="border-t border-emerald-200 pt-2 text-xs text-slate-700 num-tabular space-y-1">
                                <p>Nilai Asli: <strong class="text-[#059669]" x-text="formatIDR(activeCaseComparison.compounder.fair_value_estimate)"></strong> &bull; Harga Beli: <strong x-text="formatIDR(activeCaseComparison.compounder.market_price_peak)"></strong></p>
                                <p class="font-semibold text-[#059669]" x-text="activeCaseComparison.compounder.financial_outcome_metrics.three_year_outcome"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 wealth-panel p-6 space-y-5">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#D97706]">Detektor Penawaran Aneh</p>
                <h3 class="mt-1 font-serif text-xl font-semibold text-slate-900">Saring Janji Untung Tidak Masuk Akal</h3>
                <p class="mt-1 text-sm text-slate-600">Masukkan tawaran investasi yang kamu temui untuk mengecek apakah imbal hasilnya wajar atau berindikasi skema Ponzi.</p>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="rf-pct" class="block text-sm font-medium text-slate-800 mb-1.5">Janji Untung (%)</label>
                    <input id="rf-pct" type="number" min="0" max="500" step="0.1" x-model.number="redFlagReturnPct" class="wealth-input num-tabular font-semibold">
                </div>
                <div>
                    <label for="rf-period" class="block text-sm font-medium text-slate-800 mb-1.5">Periode Cair</label>
                    <select id="rf-period" x-model="redFlagPeriod" class="wealth-input">
                        <option value="daily">Per Hari</option>
                        <option value="weekly">Per Minggu</option>
                        <option value="monthly">Per Bulan</option>
                        <option value="yearly">Per Tahun</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap gap-1.5">
                <button type="button" @click="redFlagReturnPct = 6.4; redFlagPeriod = 'yearly'; redFlagGuaranteed = false; redFlagReferralBonus = false" class="wealth-chip text-xs">Uji: SBN 6,4%/thn</button>
                <button type="button" @click="redFlagReturnPct = 3; redFlagPeriod = 'monthly'; redFlagGuaranteed = true; redFlagReferralBonus = false" class="wealth-chip text-xs">Uji: Janji 3%/bln</button>
                <button type="button" @click="redFlagReturnPct = 1; redFlagPeriod = 'daily'; redFlagGuaranteed = true; redFlagReferralBonus = true" class="wealth-chip text-xs">Uji: Bot 1%/hari</button>
            </div>

            <div class="space-y-2.5">
                <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" x-model="redFlagGuaranteed" class="h-4 w-4 rounded border-slate-300 text-[#D97706] focus:ring-[#D97706]">
                    Diklaim "Pasti Untung / Tanpa Risiko"
                </label>
                <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" x-model="redFlagReferralBonus" class="h-4 w-4 rounded border-slate-300 text-[#D97706] focus:ring-[#D97706]">
                    Ada bonus jika mengajak teman bergabung
                </label>
            </div>

            <div class="rounded-lg border p-4 space-y-1.5"
                 :class="redFlagResult.status === 'danger' ? 'border-red-300 bg-red-50' : (redFlagResult.status === 'warning' ? 'border-amber-300 bg-amber-50' : 'border-emerald-200 bg-[#ecfdf5]')">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider" :class="redFlagResult.status === 'danger' ? 'text-[#DC2626]' : (redFlagResult.status === 'warning' ? 'text-[#D97706]' : 'text-[#059669]')">Hasil Pengecekan</span>
                    <span class="num-tabular text-xs font-semibold text-slate-700" x-text="`Setara ${redFlagResult.monthlyEquivalent}% / bln`"></span>
                </div>
                <p class="text-base font-bold text-slate-900" x-text="redFlagResult.level"></p>
                <p class="text-sm text-slate-700 leading-relaxed" x-text="redFlagResult.detail"></p>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap justify-between gap-3">
        <button type="button" @click="setModule('kalkulator')" class="wealth-btn-secondary">&larr; Kembali ke Kalkulator</button>
        <button type="button" @click="setModule('krisis')" class="wealth-btn-primary">Lanjut ke Langkah 4: Uji Krisis 30–50 Tahun &rarr;</button>
    </div>
</section>

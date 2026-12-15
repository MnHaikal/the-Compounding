<section id="anti-fomo" class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="font-sans text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">Perisai Anti-FOMO &amp; Uji Harga Wajar</h2>
            <p class="mt-1 text-sm text-slate-600">Pilih alat cek yang kamu butuhkan sebelum membeli barang atau berinvestasi.</p>
        </div>

        <div class="inline-flex flex-wrap rounded-xl border border-slate-200 bg-white p-1 gap-1">
            <button type="button" @click="antiFomoTab = 'konsumtif'" class="h-10 rounded-lg px-3.5 text-xs sm:text-sm font-semibold transition" :class="antiFomoTab === 'konsumtif' ? 'bg-[#0F3D3E] text-white' : 'text-slate-600 hover:bg-slate-50'">Barang vs Aset</button>
            <button type="button" @click="antiFomoTab = 'mos'" class="h-10 rounded-lg px-3.5 text-xs sm:text-sm font-semibold transition" :class="antiFomoTab === 'mos' ? 'bg-[#0F3D3E] text-white' : 'text-slate-600 hover:bg-slate-50'">Uji Harga Wajar</button>
            <button type="button" @click="antiFomoTab = 'ponzi'" class="h-10 rounded-lg px-3.5 text-xs sm:text-sm font-semibold transition" :class="antiFomoTab === 'ponzi' ? 'bg-[#0F3D3E] text-white' : 'text-slate-600 hover:bg-slate-50'">Cek Penipuan</button>
        </div>
    </div>

    <div x-show="antiFomoTab === 'konsumtif'" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-5 wealth-panel p-6 space-y-4">
            <h3 class="text-lg font-bold text-slate-900">Beli Barang Tren vs. Investasikan</h3>

            <div>
                <label for="cons-name" class="block text-sm font-medium text-slate-700 mb-1.5">Barang Pilihan</label>
                <input id="cons-name" type="text" x-model="consumptiveName" class="wealth-input">
                <div class="mt-2 flex flex-wrap gap-1.5">
                    <button type="button" @click="consumptiveName = 'Gawai Flagship Terbaru'; consumptiveAmount = 20000000; depreciationRatePct = 20" class="wealth-chip">Gawai Rp 20 jt</button>
                    <button type="button" @click="consumptiveName = 'Motor Hobi / Modifikasi'; consumptiveAmount = 45000000; depreciationRatePct = 15" class="wealth-chip">Motor Rp 45 jt</button>
                    <button type="button" @click="consumptiveName = 'Liburan Tren Media Sosial'; consumptiveAmount = 15000000; depreciationRatePct = 55" class="wealth-chip">Liburan Rp 15 jt</button>
                </div>
            </div>

            <div>
                <div class="flex justify-between text-sm mb-1.5">
                    <label for="cons-amount" class="font-medium text-slate-700">Harga Hari Ini</label>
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

            <div class="flex items-center justify-between gap-3">
                <span class="text-sm font-medium text-slate-700">Durasi:</span>
                <div class="inline-flex rounded-xl border border-slate-200 bg-slate-100 p-1">
                    <button type="button" @click="consumptiveYears = 5" class="rounded-lg px-3.5 py-1 text-xs font-semibold transition" :class="consumptiveYears === 5 ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600'">5 Thn</button>
                    <button type="button" @click="consumptiveYears = 20" class="rounded-lg px-3.5 py-1 text-xs font-semibold transition" :class="consumptiveYears === 20 ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600'">20 Thn</button>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 wealth-panel p-6 space-y-4">
            <div class="grid grid-cols-2 gap-4 border-b border-slate-200 pb-3">
                <div>
                    <p class="text-xs text-slate-500">Nilai Barang (<span x-text="assetVsLiability.years"></span> Thn)</p>
                    <p class="mt-0.5 num-tabular text-xl font-bold text-[#DC2626]" x-text="formatCompactIDR(assetVsLiability.endLiability)"></p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Jika Diinvestasikan (<span x-text="assetVsLiability.years"></span> Thn)</p>
                    <p class="mt-0.5 num-tabular text-xl font-bold text-[#059669]" x-text="formatCompactIDR(assetVsLiability.endAsset)"></p>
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

    <div x-show="antiFomoTab === 'mos'" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-6 wealth-panel p-6 space-y-4">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Uji Harga Wajar (Margin of Safety)</h3>
                <p class="text-xs text-slate-500">Margin of Safety = diskon keamanan agar tidak rugi jika salah hitung.</p>
            </div>

            <div class="wealth-subpanel p-3.5 space-y-2">
                <div class="flex justify-between text-xs">
                    <span class="font-semibold text-[#0F3D3E]">Hitung Cepat Nilai Wajar (EPS &times; PER)</span>
                    <span class="num-tabular font-bold" x-text="formatIDR(estimatedFairValue)"></span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 items-end">
                    <input type="number" min="1" step="10" x-model.number="estEps" class="wealth-input num-tabular text-sm" placeholder="EPS">
                    <input type="number" min="1" max="30" step="1" x-model.number="estFairPer" class="wealth-input num-tabular text-sm" placeholder="PER">
                    <button type="button" @click="applyEstimatedFairValue()" class="wealth-btn-secondary w-full text-xs col-span-2 sm:col-span-1">Pakai</button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label for="mos-fair" class="block text-xs font-medium text-slate-600 mb-1">Nilai Wajar</label>
                    <input id="mos-fair" type="number" min="1" step="50" x-model.number="mosFairValue" class="wealth-input num-tabular font-semibold">
                </div>
                <div>
                    <label for="mos-buy" class="block text-xs font-medium text-slate-600 mb-1">Harga Pasar</label>
                    <input id="mos-buy" type="number" min="1" step="50" x-model.number="mosBuyPrice" class="wealth-input num-tabular font-semibold">
                </div>
                <div>
                    <label for="mos-down" class="block text-xs font-medium text-slate-600 mb-1">Batas Turun</label>
                    <input id="mos-down" type="number" min="1" step="50" x-model.number="mosDownsidePrice" class="wealth-input num-tabular font-semibold">
                </div>
            </div>

            <div class="rounded-xl border p-4 space-y-1"
                 :class="marginOfSafetyResult.verdictTone === 'safe' ? 'border-emerald-300 bg-[#ecfdf5]' : (marginOfSafetyResult.verdictTone === 'warning' ? 'border-amber-300 bg-amber-50' : 'border-red-300 bg-red-50')">
                <div class="flex items-center justify-between text-sm font-bold">
                    <span x-text="`Margin of Safety: ${marginOfSafetyResult.mosPct}%`"></span>
                    <span class="num-tabular text-xs" x-text="`Risk : Reward = 1 : ${marginOfSafetyResult.rrRatio}`"></span>
                </div>
                <p class="text-xs font-medium text-slate-700" x-text="marginOfSafetyResult.verdict"></p>
            </div>
        </div>

        <div class="lg:col-span-6 wealth-panel p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-900">Studi Kasus BEI: FCA vs. Bisnis Sehat</h3>
                <div class="flex gap-1.5">
                    <button type="button" @click="selectedCasePair = 0" class="rounded-lg px-2.5 py-1 text-xs font-semibold" :class="selectedCasePair === 0 ? 'bg-[#0F3D3E] text-white' : 'bg-slate-100 text-slate-700'">Contoh 1</button>
                    <button type="button" @click="selectedCasePair = 1" class="rounded-lg px-2.5 py-1 text-xs font-semibold" :class="selectedCasePair === 1 ? 'bg-[#0F3D3E] text-white' : 'bg-slate-100 text-slate-700'">Contoh 2</button>
                </div>
            </div>

            <div class="space-y-3" x-show="activeCaseComparison.trap && activeCaseComparison.compounder">
                <template x-if="activeCaseComparison.trap">
                    <div class="rounded-xl border border-red-200 bg-red-50/50 p-4 space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase text-[#DC2626]">Jebakan Papan FCA (Exit Liquidity)</span>
                            <button type="button" @click="loadCaseIntoMos(activeCaseComparison.trap)" class="text-xs font-semibold text-[#0F3D3E] hover:underline">Uji Angka &larr;</button>
                        </div>
                        <p class="text-sm font-semibold text-slate-900 num-tabular">
                            Nilai Asli <span x-text="formatIDR(activeCaseComparison.trap.fair_value_estimate)"></span> vs Puncak <span class="text-[#DC2626]" x-text="formatIDR(activeCaseComparison.trap.market_price_peak)"></span>
                        </p>
                        <p class="text-xs font-medium text-[#DC2626]" x-text="activeCaseComparison.trap.financial_outcome_metrics.three_year_outcome"></p>
                    </div>
                </template>

                <template x-if="activeCaseComparison.compounder">
                    <div class="rounded-xl border border-emerald-200 bg-[#ecfdf5]/70 p-4 space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase text-[#059669]">Bisnis Fundamental Sehat</span>
                            <button type="button" @click="loadCaseIntoMos(activeCaseComparison.compounder)" class="text-xs font-semibold text-[#0F3D3E] hover:underline">Uji Angka &larr;</button>
                        </div>
                        <p class="text-sm font-semibold text-slate-900 num-tabular">
                            Nilai Asli <span class="text-[#059669]" x-text="formatIDR(activeCaseComparison.compounder.fair_value_estimate)"></span> vs Beli <span x-text="formatIDR(activeCaseComparison.compounder.market_price_peak)"></span>
                        </p>
                        <p class="text-xs font-medium text-[#059669]" x-text="activeCaseComparison.compounder.financial_outcome_metrics.three_year_outcome"></p>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <div x-show="antiFomoTab === 'ponzi'" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
        <div class="lg:col-span-6 wealth-panel p-6 space-y-4">
            <h3 class="text-lg font-bold text-slate-900">Detektor Penawaran Aneh &amp; Skema Ponzi</h3>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="rf-pct" class="block text-xs font-medium text-slate-600 mb-1">Janji Untung (%)</label>
                    <input id="rf-pct" type="number" min="0" max="500" step="0.1" x-model.number="redFlagReturnPct" class="wealth-input num-tabular font-semibold">
                </div>
                <div>
                    <label for="rf-period" class="block text-xs font-medium text-slate-600 mb-1">Periode Cair</label>
                    <select id="rf-period" x-model="redFlagPeriod" class="wealth-input text-sm">
                        <option value="daily">Per Hari</option>
                        <option value="weekly">Per Minggu</option>
                        <option value="monthly">Per Bulan</option>
                        <option value="yearly">Per Tahun</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap gap-1.5">
                <button type="button" @click="redFlagReturnPct = assetBenchmarks.SBN; redFlagPeriod = 'yearly'; redFlagGuaranteed = false; redFlagReferralBonus = false; redFlagTelegramGroup = false; redFlagNoOjkLicense = false" class="wealth-chip text-xs" x-text="`SBN ${assetBenchmarks.SBN.toFixed(1).replace('.', ',')}%/thn`"></button>
                <button type="button" @click="redFlagReturnPct = 3; redFlagPeriod = 'monthly'; redFlagGuaranteed = true; redFlagReferralBonus = false; redFlagTelegramGroup = false; redFlagNoOjkLicense = false" class="wealth-chip text-xs">Janji 3%/bln</button>
                <button type="button" @click="redFlagReturnPct = 1; redFlagPeriod = 'daily'; redFlagGuaranteed = true; redFlagReferralBonus = true; redFlagTelegramGroup = true; redFlagNoOjkLicense = true" class="wealth-chip text-xs">Bot 1%/hari</button>
            </div>

            <div class="space-y-2">
                <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" x-model="redFlagGuaranteed" class="h-4 w-4 rounded border-slate-300 text-[#D97706] focus:ring-[#D97706]">
                    Diklaim "Pasti Untung / Tanpa Risiko"
                </label>
                <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" x-model="redFlagReferralBonus" class="h-4 w-4 rounded border-slate-300 text-[#D97706] focus:ring-[#D97706]">
                    Ada bonus mengajak teman (rekrutmen)
                </label>
                <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" x-model="redFlagTelegramGroup" class="h-4 w-4 rounded border-slate-300 text-[#DC2626] focus:ring-[#DC2626]">
                    Titip dana / sinyal lewat grup Telegram atau WA
                </label>
                <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" x-model="redFlagNoOjkLicense" class="h-4 w-4 rounded border-slate-300 text-[#DC2626] focus:ring-[#DC2626]">
                    Tidak punya nomor izin OJK / Bappebti resmi
                </label>
            </div>
        </div>

        <div class="lg:col-span-6 space-y-4">
            <div class="wealth-panel p-6">
                <div class="rounded-xl border p-5 space-y-2"
                     :class="redFlagResult.status === 'danger' ? 'border-red-300 bg-red-50' : (redFlagResult.status === 'warning' ? 'border-amber-300 bg-amber-50' : 'border-emerald-200 bg-[#ecfdf5]')">
                    <div class="flex items-center justify-between text-xs font-bold uppercase">
                        <span :class="redFlagResult.status === 'danger' ? 'text-[#DC2626]' : (redFlagResult.status === 'warning' ? 'text-[#D97706]' : 'text-[#059669]')">Hasil Evaluasi</span>
                        <span class="num-tabular text-slate-700" x-text="`~${redFlagResult.monthlyEquivalent}% / bulan`"></span>
                    </div>
                    <p class="text-xl font-bold text-slate-900" x-text="redFlagResult.level"></p>
                    <p class="text-sm text-slate-700 leading-relaxed" x-text="redFlagResult.detail"></p>
                </div>
            </div>

            <div class="wealth-panel p-5 space-y-2.5">
                <p class="text-xs font-bold uppercase tracking-wider text-[#0F3D3E]">Cek Legalitas 30 Detik (OJK &amp; Satgas PASTI)</p>
                <ul class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                    <li><strong class="text-slate-800">1. Prinsip 2L:</strong> Pastikan selalu <em>Legal</em> (izin resmi) dan <em>Logis</em> (hasil masuk akal).</li>
                    <li><strong class="text-slate-800">2. Kontak OJK 157:</strong> Verifikasi nama perusahaan lewat telepon 157 atau WhatsApp <span class="font-semibold num-tabular">081-157-157-157</span>.</li>
                    <li><strong class="text-slate-800">3. Rekening Atas Nama Resmi:</strong> Tolak jika diminta transfer ke rekening pribadi/e-wallet perorangan.</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap justify-between gap-3">
        <button type="button" @click="setModule('kalkulator')" class="wealth-btn-secondary">&larr; Kalkulator</button>
        <button type="button" @click="setModule('krisis')" class="wealth-btn-primary">Lanjut: Uji Krisis &rarr;</button>
    </div>
</section>

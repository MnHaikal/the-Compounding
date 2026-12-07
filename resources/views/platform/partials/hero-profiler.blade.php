<section id="cek-profil" class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="font-sans text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                Rancang Peta Investasimu Sesuai Kondisi Hidup
            </h1>
            <p class="mt-1 text-sm sm:text-base text-slate-600">
                Mulai usia 17 untuk menang waktu, atau usia 40+ dengan strategi aman.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <button type="button" @click="applyPersonaPreset('genz')" class="wealth-chip" :class="age <= 25 && burdenCategory === 0 ? 'border-[#0F3D3E] bg-[#f0f7f7] text-[#0F3D3E] font-semibold' : ''">Gen Z (21 Thn)</button>
            <button type="button" @click="applyPersonaPreset('sandwich')" class="wealth-chip" :class="burdenCategory === 2 ? 'border-[#D97706] bg-amber-50 text-amber-900 font-semibold' : ''">Sandwich (32 Thn)</button>
            <button type="button" @click="applyPersonaPreset('latestarter')" class="wealth-chip" :class="age >= 40 && burdenCategory !== 2 ? 'border-[#0F3D3E] bg-[#f0f7f7] text-[#0F3D3E] font-semibold' : ''">Usia Matang (43 Thn)</button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-6 wealth-panel p-6 space-y-5">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label for="hero-age" class="text-sm font-semibold text-slate-800">Usia Saat Ini</label>
                    <span class="num-tabular text-base font-bold text-[#0F3D3E]" x-text="`${age} Tahun`"></span>
                </div>
                <input id="hero-age" type="range" min="17" max="65" step="1" x-model.number="age" class="range-slider">
            </div>

            <div>
                <p class="text-sm font-semibold text-slate-800 mb-2">Tanggungan Keluarga</p>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" @click="burdenCategory = 0" class="h-11 rounded-xl border text-sm font-medium transition" :class="burdenCategory === 0 ? 'border-[#0F3D3E] bg-[#0F3D3E] text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50'">Lajang</button>
                    <button type="button" @click="burdenCategory = 1" class="h-11 rounded-xl border text-sm font-medium transition" :class="burdenCategory === 1 ? 'border-[#0F3D3E] bg-[#0F3D3E] text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50'">Berkeluarga</button>
                    <button type="button" @click="burdenCategory = 2" class="h-11 rounded-xl border text-sm font-medium transition" :class="burdenCategory === 2 ? 'border-[#D97706] bg-[#D97706] text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50'">Sandwich</button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="hero-purpose" class="block text-sm font-semibold text-slate-800 mb-1.5">Tujuan Utama</label>
                    <select id="hero-purpose" x-model="purposeGoal" class="wealth-input text-sm">
                        <option value="pensiun">Dana Pensiun</option>
                        <option value="bebas_finansial">Kebebasan Finansial</option>
                        <option value="pendidikan">Pendidikan Anak</option>
                        <option value="rumah">Dana Rumah (3–5 Thn)</option>
                    </select>
                </div>
                <div>
                    <label for="hero-budget-text" class="block text-sm font-semibold text-slate-800 mb-1.5">Tabungan per Bulan</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-500">Rp</span>
                        <input id="hero-budget-text" type="text" inputmode="numeric"
                               x-effect="if (document.activeElement !== $el) $el.value = formatThousands(monthlyBudget)"
                               @focus="$el.value = monthlyBudget ? String(monthlyBudget) : ''; $el.select()"
                               @input="updateRawBudget($event.target.value)"
                               @blur="normalizeBudget(); $el.value = formatThousands(monthlyBudget)"
                               class="wealth-input num-tabular pl-10 font-semibold">
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-1.5">
                <button type="button" @click="monthlyBudget = 100000" class="wealth-chip num-tabular">Rp 100 rb</button>
                <button type="button" @click="monthlyBudget = 500000" class="wealth-chip num-tabular">Rp 500 rb</button>
                <button type="button" @click="monthlyBudget = 1000000" class="wealth-chip num-tabular">Rp 1 jt</button>
                <button type="button" @click="monthlyBudget = 3000000" class="wealth-chip num-tabular">Rp 3 jt</button>
            </div>

            <div class="wealth-subpanel p-3.5 space-y-2.5">
                <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" x-model="hasHighInterestDebt" class="h-4 w-4 rounded border-slate-300 text-[#DC2626] focus:ring-[#DC2626]">
                    <span>Punya utang bunga tinggi (&gt;15%/thn)</span>
                </label>

                <div x-show="hasHighInterestDebt" x-transition class="rounded-xl border border-red-200 bg-red-50/60 p-3 space-y-2.5 text-xs">
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label for="debt-balance" class="block font-semibold text-slate-700 mb-1">Sisa Utang (Rp)</label>
                            <input id="debt-balance" type="number" min="500000" step="500000" x-model.number="highInterestDebtBalance" class="wealth-input h-9 num-tabular text-xs font-semibold">
                        </div>
                        <div>
                            <label for="debt-rate" class="block font-semibold text-slate-700 mb-1">Bunga / Thn (%)</label>
                            <input id="debt-rate" type="number" min="5" max="100" step="1" x-model.number="highInterestDebtRatePct" class="wealth-input h-9 num-tabular text-xs font-semibold">
                        </div>
                    </div>
                    <p class="text-red-900 leading-relaxed">
                        Bunga utang bocor <strong class="num-tabular" x-text="formatIDR(debtVsInvestComparison.annualDebtCost)"></strong>/thn vs SBN aman <strong class="num-tabular" x-text="formatIDR(debtVsInvestComparison.annualSafeInvest)"></strong>/thn.
                        Fokus 80% arus kas (<span class="num-tabular font-semibold" x-text="formatIDR(debtVsInvestComparison.monthlyCashAlloc)"></span>/bln) lunas dalam ~<strong class="num-tabular" x-text="`${debtVsInvestComparison.estimatedPayoffMonths} bln`"></strong>.
                    </p>
                </div>

                <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" x-model="hasStarterEmergency" class="h-4 w-4 rounded border-slate-300 text-[#059669] focus:ring-[#059669]">
                    <span>Sudah punya dana darurat 1–3 bulan</span>
                </label>
            </div>
        </div>

        <div class="lg:col-span-6 wealth-panel p-6 space-y-5">
            <div class="flex items-center justify-between gap-2 rounded-xl border px-4 py-2.5 text-sm"
                 :class="readinessStatus.tone === 'danger' ? 'border-red-200 bg-red-50 text-red-900' : (readinessStatus.tone === 'warning' ? 'border-amber-200 bg-amber-50 text-amber-900' : 'border-emerald-200 bg-[#ecfdf5] text-[#065f46]')">
                <span class="font-semibold" x-text="readinessStatus.badge"></span>
                <span class="num-tabular text-xs font-bold" x-text="`~${allocationProfile.weightedCagr}%/thn`"></span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-12 gap-5 items-center">
                <div class="sm:col-span-5 h-44 relative flex items-center justify-center">
                    <canvas x-ref="profileChart"></canvas>
                </div>

                <div class="sm:col-span-7 space-y-2.5">
                    <div class="rounded-xl bg-[#f0f7f7] border border-[#b3d7d7] p-3 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-[#0F3D3E]">Indeks / Saham (<span x-text="allocationProfile.equityPct"></span>%)</p>
                            <p class="text-[11px] text-slate-600">Tumbuh jangka panjang</p>
                        </div>
                        <strong class="num-tabular text-sm font-bold text-slate-900" x-text="formatIDR(allocationProfile.equityNominal)"></strong>
                    </div>

                    <div class="rounded-xl bg-[#ecfdf5] border border-emerald-200 p-3 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-[#065f46]">SBN Ritel (<span x-text="allocationProfile.fixedPct"></span>%)</p>
                            <p class="text-[11px] text-slate-600">Aman dijamin negara</p>
                        </div>
                        <strong class="num-tabular text-sm font-bold text-slate-900" x-text="formatIDR(allocationProfile.fixedNominal)"></strong>
                    </div>

                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-3 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-slate-700">RDPU / Kas (<span x-text="allocationProfile.cashPct"></span>%)</p>
                            <p class="text-[11px] text-slate-500">Dana darurat cair</p>
                        </div>
                        <strong class="num-tabular text-sm font-bold text-slate-900" x-text="formatIDR(allocationProfile.cashNominal)"></strong>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 border-t border-slate-100 pt-3">
                <button type="button" @click="showAllocationDetail = !showAllocationDetail" class="font-semibold text-[#0F3D3E] hover:underline">
                    <span x-text="showAllocationDetail ? 'Tutup Penjelasan' : 'Kenapa pembagiannya seperti ini?'"></span>
                </button>
                <button type="button" @click="setModule('komitmen'); komitmenTab = 'kuis'; quizActiveTab = 'pre'" class="font-semibold text-slate-600 hover:text-[#0F3D3E]">
                    <span x-text="preTestResult ? `Skor Pre-Test: ${preTestResult.score_correct}/5` : 'Tes Insting FOMO (1 Menit)'"></span>
                </button>
            </div>

            <p x-show="showAllocationDetail" x-transition class="text-xs text-slate-600 bg-slate-50 rounded-xl p-3 border border-slate-200 leading-relaxed" x-text="allocationProfile.rationale"></p>

            <button type="button" @click="syncAllocationToCalculator()" class="wealth-btn-primary w-full">
                Hitung Masa Depan Uangmu &rarr;
            </button>
        </div>
    </div>
</section>

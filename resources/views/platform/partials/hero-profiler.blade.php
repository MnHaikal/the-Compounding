<section id="cek-profil" class="scroll-mt-24 space-y-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center border-b border-slate-200 pb-8">
        <div class="lg:col-span-8 space-y-4">
            <div class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                <svg class="h-4 w-4 text-[#059669]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    <path d="m9 12 2 2 4-4" />
                </svg>
                <span>Edukasi Pasar Modal Independen &bull; Kepatuhan OJK</span>
            </div>

            <h1 class="font-serif text-3xl sm:text-4xl lg:text-[42px] font-semibold tracking-tight text-slate-900 leading-[1.15]">
                Mulai di Usia 17 untuk Memenangkan Waktu. Mulai di Usia 40 dengan Strategi yang Tepat.
            </h1>

            <p class="text-base text-slate-600 max-w-xl">
                Rancang pembagian aset sesuai tanggungan keluarga, hitung hasil tabungan setelah inflasi, dan hindari jebakan saham gorengan.
            </p>

            <div class="flex flex-wrap items-center gap-3 pt-1">
                <a href="#profil-kondisi" class="wealth-btn-primary">
                    <span>Cek Kondisi Profilmu</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 5v14" />
                        <path d="m19 12-7 7-7-7" />
                    </svg>
                </a>
                <button type="button" @click="showPreTestDrawer = !showPreTestDrawer; $nextTick(() => document.getElementById('pretest-banner')?.scrollIntoView({ behavior: 'smooth', block: 'start' }))" class="wealth-btn-secondary">
                    <span x-text="preTestResult ? `Skor Awal: ${preTestResult.score_correct}/5` : 'Cek Insting FOMO (1 Menit)'"></span>
                </button>
            </div>
        </div>

        <div class="lg:col-span-4 wealth-panel p-5 space-y-3.5">
            <div class="flex items-center justify-between border-b border-slate-200 pb-2.5">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E]">Coba Profil Cepat</span>
                <span class="text-xs text-slate-500">Tanpa Login</span>
            </div>

            <div class="space-y-2">
                <button type="button" @click="applyPersonaPreset('genz')" class="w-full rounded-lg border px-3 py-2 text-left text-sm transition flex items-center justify-between" :class="age <= 25 && burdenCategory === 0 ? 'border-[#0F3D3E] bg-[#f0f7f7] font-semibold text-[#0F3D3E]' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50'">
                    <span>Mahasiswa / Baru Kerja</span>
                    <span class="text-xs num-tabular text-slate-500">21 Thn</span>
                </button>
                <button type="button" @click="applyPersonaPreset('sandwich')" class="w-full rounded-lg border px-3 py-2 text-left text-sm transition flex items-center justify-between" :class="burdenCategory === 2 ? 'border-[#D97706] bg-amber-50 font-semibold text-amber-900' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50'">
                    <span>Sandwich Generation</span>
                    <span class="text-xs num-tabular text-slate-500">32 Thn</span>
                </button>
                <button type="button" @click="applyPersonaPreset('latestarter')" class="w-full rounded-lg border px-3 py-2 text-left text-sm transition flex items-center justify-between" :class="age >= 40 && burdenCategory !== 2 ? 'border-[#0F3D3E] bg-[#f0f7f7] font-semibold text-[#0F3D3E]' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50'">
                    <span>Pekerja Usia Matang</span>
                    <span class="text-xs num-tabular text-slate-500">43 Thn</span>
                </button>
            </div>

            <div class="wealth-subpanel p-3 flex items-center justify-between text-xs num-tabular">
                <div>
                    <p class="text-slate-500">Alokasi Aktif</p>
                    <p class="font-bold text-slate-900 text-sm" x-text="`${allocationProfile.equityPct}/${allocationProfile.fixedPct}/${allocationProfile.cashPct}%`"></p>
                </div>
                <div class="text-right">
                    <p class="text-slate-500">Proyeksi Akhir</p>
                    <p class="font-bold text-[#059669] text-sm" x-text="formatCompactIDR(forwardSimulation.finalNominal)"></p>
                </div>
            </div>
        </div>
    </div>

    <div id="profil-kondisi" class="scroll-mt-24 wealth-panel p-6 sm:p-7 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200 pb-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E]">Langkah 1 &bull; Cek Profil</p>
                <h2 class="mt-0.5 font-serif text-2xl font-semibold text-slate-900">Pembagian Keranjang Aset Otomatis</h2>
            </div>
            <span class="num-tabular text-sm font-semibold text-[#059669]" x-text="`${allocationProfile.modeLabel} (~${allocationProfile.weightedCagr}%/thn)`"></span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-6 space-y-4">
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="hero-age" class="text-sm font-medium text-slate-800">Usiamu Sekarang</label>
                        <span class="num-tabular text-sm font-bold text-[#0F3D3E]" x-text="`${age} Tahun`"></span>
                    </div>
                    <input id="hero-age" type="range" min="17" max="65" step="1" x-model.number="age" class="range-slider">
                </div>

                <div>
                    <p class="text-sm font-medium text-slate-800 mb-1.5">Tanggungan Keluarga</p>
                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" @click="burdenCategory = 0" class="h-11 rounded-lg border px-2 text-sm font-medium transition" :class="burdenCategory === 0 ? 'border-[#0F3D3E] bg-[#0F3D3E] text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50'">Lajang</button>
                        <button type="button" @click="burdenCategory = 1" class="h-11 rounded-lg border px-2 text-sm font-medium transition" :class="burdenCategory === 1 ? 'border-[#0F3D3E] bg-[#0F3D3E] text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50'">Berkeluarga</button>
                        <button type="button" @click="burdenCategory = 2" class="h-11 rounded-lg border px-2 text-sm font-medium transition" :class="burdenCategory === 2 ? 'border-[#D97706] bg-[#D97706] text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50'">Sandwich Gen</button>
                    </div>
                    <p class="mt-1 text-xs text-slate-500">Sandwich Gen = menanggung anak &amp; orang tua.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="hero-purpose" class="block text-sm font-medium text-slate-800 mb-1.5">Tujuan Utama</label>
                        <select id="hero-purpose" x-model="purposeGoal" class="wealth-input text-sm">
                            <option value="pensiun">Dana Pensiun</option>
                            <option value="bebas_finansial">Kebebasan Finansial</option>
                            <option value="pendidikan">Dana Pendidikan Anak</option>
                            <option value="rumah">Dana Rumah (3–5 Thn)</option>
                        </select>
                    </div>
                    <div>
                        <label for="hero-budget-text" class="block text-sm font-medium text-slate-800 mb-1.5">Sisihkan per Bulan</label>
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

                <div class="rounded-lg border border-slate-200 bg-slate-50/70 p-3.5 space-y-2">
                    <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                        <input type="checkbox" x-model="hasHighInterestDebt" class="h-4 w-4 rounded border-slate-300 text-[#DC2626] focus:ring-[#DC2626]">
                        <span>Masih punya utang bunga tinggi (&gt;15%/thn)</span>
                    </label>
                    <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                        <input type="checkbox" x-model="hasStarterEmergency" class="h-4 w-4 rounded border-slate-300 text-[#059669] focus:ring-[#059669]">
                        <span>Sudah punya dana darurat 1–3 bulan</span>
                    </label>
                </div>
            </div>

            <div class="lg:col-span-6 space-y-4">
                <div class="rounded-lg border px-4 py-2.5 text-sm"
                     :class="readinessStatus.tone === 'danger' ? 'border-red-200 bg-red-50 text-red-900' : (readinessStatus.tone === 'warning' ? 'border-amber-200 bg-amber-50 text-amber-900' : 'border-emerald-200 bg-[#ecfdf5] text-[#065f46]')">
                    <p class="font-semibold" x-text="readinessStatus.badge"></p>
                    <p class="text-xs text-slate-700" x-text="readinessStatus.message"></p>
                </div>

                <div class="wealth-subpanel p-5 space-y-4">
                    <div class="space-y-2">
                        <div class="flex h-5 w-full overflow-hidden rounded-md border border-slate-200">
                            <div class="bg-[#0F3D3E] transition-all duration-300" :style="`width: ${allocationProfile.equityPct}%`"></div>
                            <div class="bg-[#059669] transition-all duration-300" :style="`width: ${allocationProfile.fixedPct}%`"></div>
                            <div class="bg-slate-400 transition-all duration-300" :style="`width: ${allocationProfile.cashPct}%`"></div>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-700 num-tabular">
                            <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-[#0F3D3E]"></span>Saham/Indeks <strong x-text="`${allocationProfile.equityPct}%`"></strong></span>
                            <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-[#059669]"></span>SBN Ritel <strong x-text="`${allocationProfile.fixedPct}%`"></strong></span>
                            <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-slate-400"></span>RDPU/Kas <strong x-text="`${allocationProfile.cashPct}%`"></strong></span>
                        </div>
                    </div>

                    <div class="divide-y divide-slate-200 border-t border-slate-200 text-sm">
                        <div class="py-2 flex items-center justify-between gap-3">
                            <span><strong>RDPU</strong> <span class="text-xs text-slate-500">&bull; Dana darurat cair</span></span>
                            <strong class="num-tabular text-slate-900 shrink-0" x-text="formatIDR(allocationProfile.cashNominal)"></strong>
                        </div>
                        <div class="py-2 flex items-center justify-between gap-3">
                            <span><strong>SBN Ritel</strong> <span class="text-xs text-slate-500">&bull; Kupon tetap negara</span></span>
                            <strong class="num-tabular text-slate-900 shrink-0" x-text="formatIDR(allocationProfile.fixedNominal)"></strong>
                        </div>
                        <div class="py-2 flex items-center justify-between gap-3">
                            <span><strong>Indeks / Saham</strong> <span class="text-xs text-slate-500">&bull; Tumbuh jangka panjang</span></span>
                            <strong class="num-tabular text-slate-900 shrink-0" x-text="formatIDR(allocationProfile.equityNominal)"></strong>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-2 text-xs">
                        <button type="button" @click="showAllocationDetail = !showAllocationDetail" class="font-semibold text-[#0F3D3E] hover:underline">
                            <span x-text="showAllocationDetail ? 'Tutup Penjelasan' : 'Lihat Alasan Pembagian'"></span>
                        </button>
                        <span class="text-slate-500">Simulasi edukatif • Non-Solicitation OJK</span>
                    </div>

                    <p x-show="showAllocationDetail" x-transition class="text-xs text-slate-600 leading-relaxed border-t border-slate-200 pt-2.5" x-text="allocationProfile.rationale"></p>

                    <button type="button" @click="syncAllocationToCalculator()" class="wealth-btn-primary w-full">
                        Terapkan ke Kalkulator Masa Depan &rarr;
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

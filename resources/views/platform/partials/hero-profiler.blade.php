<section id="cek-profil" class="scroll-mt-24">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
        <div class="lg:col-span-7 space-y-6 pt-2">
            <div class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm font-medium text-slate-700">
                <svg class="h-4 w-4 text-[#059669]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    <path d="m9 12 2 2 4-4" />
                </svg>
                <span>Alat Kalibrasi Investasi Independen &bull; Sesuai Prinsip OJK</span>
            </div>

            <h1 class="font-serif text-3xl sm:text-4xl lg:text-[44px] font-semibold tracking-tight text-slate-900 leading-[1.15]">
                Mulai di Usia 17 untuk Memenangkan Waktu. Mulai di Usia 40 dengan Strategi yang Tepat.
            </h1>

            <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                Banyak orang menunda berinvestasi karena merasa modalnya terlalu kecil, atau panik merasa sudah terlambat menjelang pensiun. Di sini, kamu bisa menghitung masa depan uangmu secara jujur, melihat pembagian keranjang aset sesuai tanggungan keluarga, dan terhindar dari jebakan saham gorengan.
            </p>

            <div class="flex flex-wrap items-center gap-3 pt-1">
                <a href="#workspace-nav" data-module-link="kalkulator" class="wealth-btn-primary">
                    <span>Mulai Hitung Masa Depan</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </a>
                <a href="#workspace-nav" data-module-link="antifomo" class="wealth-btn-secondary">Uji Kewajaran Harga &amp; Risiko</a>
            </div>

            <div class="border-t border-slate-200 pt-5 space-y-2.5">
                <p class="text-sm font-medium text-slate-600">Coba profil contoh dalam 1 klik:</p>
                <div class="flex flex-wrap gap-2">
                    <button type="button" @click="applyPersonaPreset('genz')" class="wealth-chip">Mahasiswa / Baru Kerja (21 Thn)</button>
                    <button type="button" @click="applyPersonaPreset('sandwich')" class="wealth-chip">Sandwich Generation (32 Thn)</button>
                    <button type="button" @click="applyPersonaPreset('latestarter')" class="wealth-chip">Pekerja Usia Matang (43 Thn)</button>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 wealth-panel p-6 sm:p-7 space-y-6">
            <div class="border-b border-slate-200 pb-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E]">Langkah 1 &bull; Cek Profil Kondisi Hidup</p>
                <h2 class="mt-1 font-serif text-2xl font-semibold text-slate-900">Pembagian Keranjang Aset Otomatis</h2>
                <p class="mt-1 text-sm text-slate-600">Langsung tampil tanpa perlu login. Semua hitungan aman di perangkatmu.</p>
            </div>

            <div class="space-y-5">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="hero-age" class="text-sm font-medium text-slate-800">Usiamu Sekarang</label>
                        <span class="num-tabular text-base font-bold text-[#0F3D3E]" x-text="`${age} Tahun`"></span>
                    </div>
                    <input id="hero-age" type="range" min="17" max="65" step="1" x-model.number="age" class="range-slider">
                    <div class="mt-1.5 flex justify-between text-xs text-slate-500">
                        <span>17 thn</span>
                        <span>40+ thn (Mode Perlindungan)</span>
                        <span>65 thn</span>
                    </div>
                </div>

                <div>
                    <p class="text-sm font-medium text-slate-800 mb-2">Status Tanggungan Keluarga</p>
                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" @click="burdenCategory = 0"
                                class="h-11 rounded-lg border px-2 text-sm font-medium transition"
                                :class="burdenCategory === 0 ? 'border-[#0F3D3E] bg-[#0F3D3E] text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50'">
                            Lajang
                        </button>
                        <button type="button" @click="burdenCategory = 1"
                                class="h-11 rounded-lg border px-2 text-sm font-medium transition"
                                :class="burdenCategory === 1 ? 'border-[#0F3D3E] bg-[#0F3D3E] text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50'">
                            Berkeluarga
                        </button>
                        <button type="button" @click="burdenCategory = 2"
                                class="h-11 rounded-lg border px-2 text-sm font-medium transition"
                                :class="burdenCategory === 2 ? 'border-[#D97706] bg-[#D97706] text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50'">
                            Sandwich Gen
                        </button>
                    </div>
                    <p class="mt-1.5 text-xs text-slate-500">Sandwich Generation = Menanggung biaya hidup anak sekaligus orang tua atau mertua.</p>
                </div>

                <div>
                    <label for="hero-purpose" class="block text-sm font-medium text-slate-800 mb-1.5">Tujuan Utama Menabung</label>
                    <select id="hero-purpose" x-model="purposeGoal" class="wealth-input">
                        <option value="pensiun">Dana Pensiun Mandiri (Sebelum Usia 56)</option>
                        <option value="bebas_finansial">Kebebasan Finansial Jangka Panjang</option>
                        <option value="pendidikan">Dana Pendidikan Anak</option>
                        <option value="rumah">Dana Rumah Pertama / Aset Produktif</option>
                    </select>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="hero-budget-text" class="text-sm font-medium text-slate-800">Kemampuan Sisihkan per Bulan</label>
                        <span class="num-tabular text-sm font-semibold text-slate-900" x-text="formatIDR(monthlyBudget)"></span>
                    </div>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-500">Rp</span>
                        <input id="hero-budget-text" type="text" inputmode="numeric"
                               x-effect="if (document.activeElement !== $el) $el.value = formatThousands(monthlyBudget)"
                               @focus="$el.value = monthlyBudget ? String(monthlyBudget) : ''; $el.select()"
                               @input="updateRawBudget($event.target.value)"
                               @blur="normalizeBudget(); $el.value = formatThousands(monthlyBudget)"
                               class="wealth-input num-tabular pl-10 font-semibold">
                    </div>
                    <div class="mt-2.5 flex flex-wrap gap-1.5">
                        <button type="button" @click="monthlyBudget = 100000" class="wealth-chip num-tabular">Rp 100 rb</button>
                        <button type="button" @click="monthlyBudget = 500000" class="wealth-chip num-tabular">Rp 500 rb</button>
                        <button type="button" @click="monthlyBudget = 1000000" class="wealth-chip num-tabular">Rp 1 jt</button>
                        <button type="button" @click="monthlyBudget = 3000000" class="wealth-chip num-tabular">Rp 3 jt</button>
                    </div>
                </div>

                <div class="rounded-lg border border-slate-200 bg-slate-50/70 p-3.5 space-y-2.5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-600">Cek Kesiapan Dasar Sebelum Mulai</p>
                    <label class="flex items-start gap-2.5 text-xs text-slate-700 cursor-pointer">
                        <input type="checkbox" x-model="hasHighInterestDebt" class="mt-0.5 h-4 w-4 rounded border-slate-300 text-[#DC2626] focus:ring-[#DC2626]">
                        <span>Masih punya utang konsumtif berbunga tinggi (&gt;15%/thn, mis. pinjol/kartu kredit)</span>
                    </label>
                    <label class="flex items-start gap-2.5 text-xs text-slate-700 cursor-pointer">
                        <input type="checkbox" x-model="hasStarterEmergency" class="mt-0.5 h-4 w-4 rounded border-slate-300 text-[#059669] focus:ring-[#059669]">
                        <span>Sudah punya dana darurat awal minimal 1–3 bulan pengeluaran</span>
                    </label>
                    <div class="rounded-md border px-3 py-2 text-xs leading-relaxed"
                         :class="readinessStatus.tone === 'danger' ? 'border-red-200 bg-red-50 text-red-900' : (readinessStatus.tone === 'warning' ? 'border-amber-200 bg-amber-50 text-amber-900' : 'border-emerald-200 bg-[#ecfdf5] text-[#065f46]')">
                        <p class="font-semibold" x-text="readinessStatus.badge"></p>
                        <p class="mt-0.5 text-slate-700" x-text="readinessStatus.message"></p>
                    </div>
                </div>
            </div>

            <div class="wealth-subpanel p-4 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-sm font-semibold text-slate-900" x-text="allocationProfile.modeLabel"></span>
                    <span class="num-tabular text-xs font-semibold text-[#059669]" x-text="`Rata-rata historis ~${allocationProfile.weightedCagr}%/thn`"></span>
                </div>

                <div class="space-y-2">
                    <div class="flex h-4 w-full overflow-hidden rounded-md border border-slate-200">
                        <div class="bg-[#0F3D3E] transition-all duration-300" :style="`width: ${allocationProfile.equityPct}%`" title="Saham / Reksa Dana Indeks"></div>
                        <div class="bg-[#059669] transition-all duration-300" :style="`width: ${allocationProfile.fixedPct}%`" title="Obligasi Negara / SBN Ritel"></div>
                        <div class="bg-slate-400 transition-all duration-300" :style="`width: ${allocationProfile.cashPct}%`" title="Reksa Dana Pasar Uang (RDPU)"></div>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-700 num-tabular">
                        <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-[#0F3D3E]"></span>Saham/Indeks <strong x-text="`${allocationProfile.equityPct}%`"></strong></span>
                        <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-[#059669]"></span>SBN Ritel <strong x-text="`${allocationProfile.fixedPct}%`"></strong></span>
                        <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-slate-400"></span>RDPU/Kas <strong x-text="`${allocationProfile.cashPct}%`"></strong></span>
                    </div>
                </div>

                <div class="space-y-2 border-t border-slate-200 pt-3 text-xs text-slate-600">
                    <div class="flex justify-between">
                        <span><strong>RDPU</strong> = Tabungan aman sangat cair untuk dana darurat</span>
                        <strong class="num-tabular text-slate-900 shrink-0 ml-2" x-text="formatIDR(allocationProfile.cashNominal)"></strong>
                    </div>
                    <div class="flex justify-between">
                        <span><strong>SBN</strong> = Surat utang negara dengan kupon tetap aman</span>
                        <strong class="num-tabular text-slate-900 shrink-0 ml-2" x-text="formatIDR(allocationProfile.fixedNominal)"></strong>
                    </div>
                    <div class="flex justify-between">
                        <span><strong>Indeks / Saham Sehat</strong> = Mesin tumbuh jangka panjang</span>
                        <strong class="num-tabular text-slate-900 shrink-0 ml-2" x-text="formatIDR(allocationProfile.equityNominal)"></strong>
                    </div>
                </div>

                <p class="text-sm text-slate-700 leading-relaxed" x-text="allocationProfile.rationale"></p>

                <button type="button" @click="syncAllocationToCalculator()" class="wealth-btn-primary w-full">
                    Gunakan Pembagian Ini di Kalkulator
                </button>

                <p class="text-xs text-slate-500 leading-relaxed border-t border-slate-200 pt-3">
                    Catatan OJK (Non-Solicitation): Pembagian di atas adalah simulasi edukasi berbasis data historis 20 tahun, bukan ajakan membeli kode saham tertentu.
                </p>
            </div>
        </div>
    </div>
</section>

<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 panel-card p-6 space-y-5">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-brand-700">Kalibrasi Profil 3 Dimensi</p>
                <h2 class="mt-1 text-xl font-extrabold tracking-tight text-ink-950">Profiler Fase Kehidupan &amp; Beban Tanggungan</h2>
                <p class="mt-1 text-xs text-ink-600">Menentukan komposisi aset adaptif berdasarkan usia, kapasitas tabungan bulanan, dan struktur tanggungan keluarga.</p>
            </div>

            <div>
                <div class="flex items-center justify-between mb-2">
                    <label for="profiler-age" class="text-xs font-bold text-ink-800">Usia Saat Ini</label>
                    <span class="tabular-nums-mono text-sm font-extrabold text-brand-700" x-text="`${age} Tahun`"></span>
                </div>
                <input id="profiler-age" type="range" min="17" max="65" step="1" x-model.number="age" class="range-slider">
                <div class="mt-1.5 flex justify-between text-[11px] text-ink-400">
                    <span>17 thn</span>
                    <span>40+ thn (Mode Perlindungan)</span>
                    <span>65 thn</span>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="profiler-budget" class="text-xs font-bold text-ink-800">Kapasitas Investasi Bulanan (IDR)</label>
                    <span class="tabular-nums-mono text-xs font-bold text-ink-900" x-text="formatIDR(monthlyBudget)"></span>
                </div>
                <input id="profiler-budget" type="number" min="10000" max="1000000000" step="50000" x-model.number="monthlyBudget" class="input-field tabular-nums-mono">
                <div class="mt-2 flex flex-wrap gap-1.5">
                    <button type="button" @click="monthlyBudget = 250000" class="rounded-lg border border-ink-200 bg-ink-50 hover:bg-ink-100 px-2.5 py-1 text-[11px] font-semibold text-ink-700">Rp250 Rb</button>
                    <button type="button" @click="monthlyBudget = 1000000" class="rounded-lg border border-ink-200 bg-ink-50 hover:bg-ink-100 px-2.5 py-1 text-[11px] font-semibold text-ink-700">Rp1 Jt</button>
                    <button type="button" @click="monthlyBudget = 3000000" class="rounded-lg border border-ink-200 bg-ink-50 hover:bg-ink-100 px-2.5 py-1 text-[11px] font-semibold text-ink-700">Rp3 Jt</button>
                    <button type="button" @click="monthlyBudget = 7500000" class="rounded-lg border border-ink-200 bg-ink-50 hover:bg-ink-100 px-2.5 py-1 text-[11px] font-semibold text-ink-700">Rp7,5 Jt</button>
                </div>
            </div>

            <div>
                <p class="text-xs font-bold text-ink-800 mb-2">Struktur Beban Tanggungan</p>
                <div class="space-y-2">
                    <button type="button" @click="burdenCategory = 0"
                            class="w-full rounded-xl border p-3.5 text-left transition"
                            :class="burdenCategory === 0 ? 'border-brand-700 bg-brand-50/70 ring-1 ring-brand-700/20' : 'border-ink-200 bg-white hover:bg-ink-50'">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-ink-900">Lajang (Tanpa Tanggungan)</span>
                            <span class="text-[11px] font-semibold text-brand-700">Runway Maksimal</span>
                        </div>
                        <p class="mt-0.5 text-[11px] text-ink-600">Fleksibilitas arus kas tinggi untuk instrumen pertumbuhan jangka panjang.</p>
                    </button>

                    <button type="button" @click="burdenCategory = 1"
                            class="w-full rounded-xl border p-3.5 text-left transition"
                            :class="burdenCategory === 1 ? 'border-brand-700 bg-brand-50/70 ring-1 ring-brand-700/20' : 'border-ink-200 bg-white hover:bg-ink-50'">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-ink-900">Menikah dengan Anak</span>
                            <span class="text-[11px] font-semibold text-sky-700">Tanggungan Vertikal</span>
                        </div>
                        <p class="mt-0.5 text-[11px] text-ink-600">Menjaga keseimbangan dana pendidikan dan cadangan darurat keluarga.</p>
                    </button>

                    <button type="button" @click="burdenCategory = 2"
                            class="w-full rounded-xl border p-3.5 text-left transition"
                            :class="burdenCategory === 2 ? 'border-amber-600 bg-amber-50/80 ring-1 ring-amber-600/20' : 'border-ink-200 bg-white hover:bg-ink-50'">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-ink-900">Sandwich Generation</span>
                            <span class="text-[11px] font-semibold text-amber-800">Sabuk Pengaman Aktif</span>
                        </div>
                        <p class="mt-0.5 text-[11px] text-ink-600">Menopang anak dan orang tua sekaligus; prioritas likuiditas dan SBN.</p>
                    </button>
                </div>
            </div>

            <div class="rounded-xl bg-ink-950 p-4 text-white">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-medium text-ink-300">Indeks Fleksibilitas Likuiditas</span>
                    <span class="tabular-nums-mono font-bold text-brand-400" x-text="`${allocationProfile.flexibilityRatio} / 100`"></span>
                </div>
                <div class="mt-2.5 h-1.5 w-full rounded-full bg-ink-800 overflow-hidden">
                    <div class="h-full rounded-full bg-brand-500 transition-all duration-300" :style="`width: ${allocationProfile.flexibilityRatio}%`"></div>
                </div>
                <p class="mt-2.5 text-[11px] text-ink-300" x-text="`Dana darurat disarankan: ${allocationProfile.emergencyMonths} bulan pengeluaran pada Pasar Uang (RDPU).`"></p>
            </div>
        </div>

        <div class="lg:col-span-7 space-y-6">
            <div class="panel-card p-6">
                <div class="flex flex-wrap items-start justify-between gap-3 mb-5">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="badge-pill bg-ink-950 text-white" x-text="allocationProfile.modeLabel"></span>
                            <span x-show="allocationProfile.catchUpMode" class="badge-pill bg-amber-100 text-amber-900 border border-amber-300">
                                Catch-Up Mode (Usia 40+)
                            </span>
                        </div>
                        <h3 class="mt-2 text-lg font-extrabold tracking-tight text-ink-950">Matriks Alokasi Kelas Aset Rekomendasi</h3>
                    </div>
                    <div class="text-right">
                        <p class="text-[11px] font-medium text-ink-500">CAGR Tertimbang Historis</p>
                        <p class="tabular-nums-mono text-2xl font-extrabold text-brand-700" x-text="`${allocationProfile.weightedCagr}% p.a.`"></p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                    <div class="md:col-span-5 h-60 relative">
                        <canvas x-ref="allocationChart"></canvas>
                    </div>
                    <div class="md:col-span-7 space-y-3">
                        <div class="rounded-xl border border-sky-200/80 bg-sky-50/50 p-3.5 flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold text-ink-900">Pasar Uang / RDPU</p>
                                <p class="text-[11px] text-ink-600">Dana darurat likuiditas tinggi (4,8%–5,5% p.a.)</p>
                            </div>
                            <div class="text-right">
                                <p class="tabular-nums-mono text-base font-extrabold text-sky-800" x-text="`${allocationProfile.cashPct}%`"></p>
                                <p class="tabular-nums-mono text-[11px] text-ink-600" x-text="formatIDR(allocationProfile.cashNominal)"></p>
                            </div>
                        </div>

                        <div class="rounded-xl border border-emerald-200/80 bg-emerald-50/50 p-3.5 flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold text-ink-900">Pendapatan Tetap / SBN Ritel</p>
                                <p class="text-[11px] text-ink-600">Jangkar kupon negara (6,0%–6,8% p.a.)</p>
                            </div>
                            <div class="text-right">
                                <p class="tabular-nums-mono text-base font-extrabold text-emerald-800" x-text="`${allocationProfile.fixedPct}%`"></p>
                                <p class="tabular-nums-mono text-[11px] text-ink-600" x-text="formatIDR(allocationProfile.fixedNominal)"></p>
                            </div>
                        </div>

                        <div class="rounded-xl border border-ink-200 bg-ink-50 p-3.5 flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold text-ink-900">Ekuitas Indeks / Blue Chip</p>
                                <p class="text-[11px] text-ink-600" x-text="allocationProfile.catchUpMode ? 'Fokus emiten dividen stabil (dividend aristocrats)' : 'Pertumbuhan indeks IHSG/IDX30 (10,5%–12,5% p.a.)'"></p>
                            </div>
                            <div class="text-right">
                                <p class="tabular-nums-mono text-base font-extrabold text-ink-950" x-text="`${allocationProfile.equityPct}%`"></p>
                                <p class="tabular-nums-mono text-[11px] text-ink-600" x-text="formatIDR(allocationProfile.equityNominal)"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="mt-4 rounded-xl bg-ink-50 border border-ink-200/80 p-3.5 text-xs text-ink-700 leading-relaxed" x-text="allocationProfile.rationale"></p>

                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50/70 p-3.5 text-[11px] text-amber-950 leading-relaxed">
                    <p class="font-bold text-amber-900 mb-0.5">Penafian Kepatuhan POJK (Non-Solicitation Guard)</p>
                    <p x-text="pojkDisclaimer"></p>
                </div>
            </div>

            <div class="panel-card p-6">
                <h3 class="text-sm font-extrabold text-ink-950 mb-3">Data Acuan Historis 20 Tahun Terkurasi</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-ink-200 text-ink-500 uppercase text-[10px] tracking-wider">
                                <th class="py-2 pr-3">Kelas Aset</th>
                                <th class="py-2 px-3">Rentang Imbal Hasil</th>
                                <th class="py-2 px-3">Volatilitas</th>
                                <th class="py-2 pl-3">Basis Rujukan Historis</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ink-100">
                            <template x-for="asset in assetClasses" :key="asset.code">
                                <tr>
                                    <td class="py-2.5 pr-3 font-semibold text-ink-900" x-text="asset.name"></td>
                                    <td class="py-2.5 px-3 tabular-nums-mono font-bold text-brand-700" x-text="`${asset.historical_return_min.toFixed(1)}% – ${asset.historical_return_max.toFixed(1)}%`"></td>
                                    <td class="py-2.5 px-3">
                                        <span class="rounded-md px-2 py-0.5 text-[10px] font-semibold"
                                              :class="asset.volatility_level === 'LOW' ? 'bg-emerald-50 text-emerald-800' : (asset.volatility_level === 'MODERATE' ? 'bg-amber-50 text-amber-800' : 'bg-rose-50 text-rose-800')"
                                              x-text="asset.volatility_level"></span>
                                    </td>
                                    <td class="py-2.5 pl-3 text-ink-600" x-text="asset.historical_basis"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div class="mt-5 flex justify-end">
                    <button type="button" @click="expectedReturnPct = allocationProfile.weightedCagr; setStage('compounding')" class="rounded-xl bg-ink-950 px-5 py-2.5 text-xs sm:text-sm font-semibold text-white shadow-sm hover:bg-brand-800 transition">
                        Terapkan ke Simulasi Compounding &rarr;
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

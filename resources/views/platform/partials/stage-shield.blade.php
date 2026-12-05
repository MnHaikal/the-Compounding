<div class="space-y-6">
    <div class="panel-card p-6 sm:p-7">
        <div class="mb-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-rose-700">Analisis Alokasi Konsumtif vs Produktif</p>
            <h2 class="mt-1 text-xl font-extrabold tracking-tight text-ink-950">Komparasi Aset Produktif vs. Liabilitas Konsumtif (5 Tahun)</h2>
            <p class="mt-0.5 text-xs text-ink-600">Mengukur selisih kekayaan bersih antara depresiasi barang konsumtif dan pertumbuhan modal produktif.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-5 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-ink-800 mb-1.5">Objek Pengeluaran Konsumtif</label>
                    <input type="text" x-model="consumptiveName" class="input-field">
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        <button type="button" @click="consumptiveName = 'Gawai Flagship Terbaru'; consumptiveAmount = 20000000; depreciationRatePct = 20" class="rounded-lg border border-ink-200 bg-ink-50 px-2.5 py-1 text-[11px] font-semibold text-ink-700">Gawai Rp20 Jt</button>
                        <button type="button" @click="consumptiveName = 'Motor Hobi / Modifikasi'; consumptiveAmount = 45000000; depreciationRatePct = 15" class="rounded-lg border border-ink-200 bg-ink-50 px-2.5 py-1 text-[11px] font-semibold text-ink-700">Motor Rp45 Jt</button>
                        <button type="button" @click="consumptiveName = 'Liburan Impulsif'; consumptiveAmount = 15000000; depreciationRatePct = 55" class="rounded-lg border border-ink-200 bg-ink-50 px-2.5 py-1 text-[11px] font-semibold text-ink-700">Gaya Hidup Rp15 Jt</button>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between text-xs mb-1.5">
                        <label class="font-bold text-ink-800">Nominal Pembelian (IDR)</label>
                        <span class="tabular-nums-mono font-bold text-ink-950" x-text="formatIDR(consumptiveAmount)"></span>
                    </div>
                    <input type="range" min="2000000" max="100000000" step="1000000" x-model.number="consumptiveAmount" class="range-slider">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-ink-800 mb-1">Depresiasi / thn (%)</label>
                        <input type="number" min="5" max="60" x-model.number="depreciationRatePct" class="input-field tabular-nums-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink-800 mb-1">Return Produktif (%)</label>
                        <input type="number" min="4" max="15" step="0.5" x-model.number="productiveReturnPct" class="input-field tabular-nums-mono">
                    </div>
                </div>

                <div class="rounded-xl bg-ink-950 p-4 text-white">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-brand-300">Selisih Kekayaan Tahun ke-5</p>
                    <p class="mt-1 tabular-nums-mono text-2xl font-extrabold text-white" x-text="formatIDR(assetVsLiability.wealthGap)"></p>
                    <p class="mt-1 text-xs text-ink-300">
                        Nilai sisa <span x-text="consumptiveName"></span>: <strong class="text-rose-300" x-text="formatCompactIDR(assetVsLiability.endLiability)"></strong> vs. Aset Produktif: <strong class="text-brand-300" x-text="formatCompactIDR(assetVsLiability.endAsset)"></strong>
                    </p>
                </div>
            </div>

            <div class="lg:col-span-7 h-72 relative">
                <canvas x-ref="assetVsLiabilityChart"></canvas>
            </div>
        </div>
    </div>

    <div class="panel-card p-6 sm:p-7 space-y-6">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-700">Metodologi Benjamin Graham</p>
            <h2 class="mt-1 text-xl font-extrabold tracking-tight text-ink-950">Lab Valuasi: Margin of Safety &amp; Risk-to-Reward</h2>
            <p class="mt-1 text-xs text-ink-600">Rumus standar: <code class="font-mono bg-ink-100 px-2 py-0.5 rounded text-ink-900">Margin of Safety (%) = ((Nilai Wajar - Harga Beli) / Nilai Wajar) * 100%</code></p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-1 gap-3">
                <div>
                    <label class="block text-xs font-bold text-ink-800 mb-1">Estimasi Nilai Wajar / Intrinsik (Rp)</label>
                    <input type="number" min="1" step="50" x-model.number="mosFairValue" class="input-field tabular-nums-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink-800 mb-1">Harga Beli Pasar Saat Ini (Rp)</label>
                    <input type="number" min="1" step="50" x-model.number="mosBuyPrice" class="input-field tabular-nums-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink-800 mb-1">Batas Risiko Penurunan / Downside (Rp)</label>
                    <input type="number" min="1" step="50" x-model.number="mosDownsidePrice" class="input-field tabular-nums-mono">
                </div>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="rounded-xl border p-4"
                     :class="marginOfSafetyResult.verdictTone === 'safe' ? 'border-emerald-300 bg-emerald-50/70' : (marginOfSafetyResult.verdictTone === 'warning' ? 'border-amber-300 bg-amber-50/70' : 'border-rose-300 bg-rose-50/70')">
                    <p class="text-xs font-semibold text-ink-700">Margin of Safety</p>
                    <p class="mt-1.5 tabular-nums-mono text-3xl font-extrabold"
                       :class="marginOfSafetyResult.verdictTone === 'safe' ? 'text-emerald-900' : (marginOfSafetyResult.verdictTone === 'warning' ? 'text-amber-900' : 'text-rose-800')"
                       x-text="`${marginOfSafetyResult.mosPct}%`"></p>
                </div>

                <div class="rounded-xl border border-ink-200 bg-ink-50/70 p-4">
                    <p class="text-xs font-semibold text-ink-600">Rasio Risk-to-Reward</p>
                    <p class="mt-1.5 tabular-nums-mono text-3xl font-extrabold text-ink-950" x-text="`1 : ${marginOfSafetyResult.rrRatio}`"></p>
                    <p class="mt-1 text-[11px] text-ink-500" x-text="`Potensi naik ${marginOfSafetyResult.upsidePct}% vs risiko turun ${marginOfSafetyResult.downsidePct}%`"></p>
                </div>

                <div class="rounded-xl bg-ink-950 text-white p-4 flex flex-col justify-center">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-brand-300">Status Kalibrasi</p>
                    <p class="mt-1.5 text-xs font-semibold leading-relaxed" x-text="marginOfSafetyResult.verdict"></p>
                </div>
            </div>
        </div>

        <div class="border-t border-ink-200 pt-5">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <h3 class="text-sm font-extrabold text-ink-950">Studi Kasus Historis BEI: Jebakan Papan Pemantauan Khusus (FCA) vs. Fundamental Compounder</h3>
                <div class="flex gap-1.5">
                    <button type="button" @click="selectedCasePair = 0" class="rounded-lg px-3 py-1.5 text-xs font-semibold transition" :class="selectedCasePair === 0 ? 'bg-ink-950 text-white' : 'bg-ink-100 text-ink-700 hover:bg-ink-200'">Studi Kasus 1</button>
                    <button type="button" @click="selectedCasePair = 1" class="rounded-lg px-3 py-1.5 text-xs font-semibold transition" :class="selectedCasePair === 1 ? 'bg-ink-950 text-white' : 'bg-ink-100 text-ink-700 hover:bg-ink-200'">Studi Kasus 2</button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5" x-show="activeCaseComparison.trap && activeCaseComparison.compounder">
                <template x-if="activeCaseComparison.trap">
                    <div class="rounded-xl border border-rose-200 bg-rose-50/40 p-5 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="badge-pill bg-rose-700 text-white">Papan Pemantauan Khusus (FCA)</span>
                            <button type="button" @click="loadCaseIntoMos(activeCaseComparison.trap)" class="text-xs font-semibold text-rose-800 hover:underline">Simulasikan di Kalkulator &uarr;</button>
                        </div>
                        <h4 class="text-sm font-extrabold text-ink-950" x-text="activeCaseComparison.trap.title"></h4>
                        <p class="text-xs text-ink-700 leading-relaxed" x-text="activeCaseComparison.trap.description"></p>
                        <div class="grid grid-cols-2 gap-2 text-[11px] bg-white rounded-lg p-3 border border-rose-100">
                            <div><span class="text-ink-500">Nilai Wajar:</span> <strong class="tabular-nums-mono" x-text="formatIDR(activeCaseComparison.trap.fair_value_estimate)"></strong></div>
                            <div><span class="text-ink-500">Harga Puncak:</span> <strong class="tabular-nums-mono text-rose-700" x-text="formatIDR(activeCaseComparison.trap.market_price_peak)"></strong></div>
                            <div><span class="text-ink-500">PER / PBV:</span> <strong x-text="`${activeCaseComparison.trap.financial_outcome_metrics.per_ratio} / ${activeCaseComparison.trap.financial_outcome_metrics.pbv_ratio}`"></strong></div>
                            <div><span class="text-ink-500">Arus Kas:</span> <strong class="text-rose-700" x-text="activeCaseComparison.trap.financial_outcome_metrics.operating_cash_flow"></strong></div>
                        </div>
                        <p class="text-xs font-semibold text-rose-900 bg-rose-100/70 rounded-lg p-2.5" x-text="activeCaseComparison.trap.financial_outcome_metrics.fca_status"></p>
                    </div>
                </template>

                <template x-if="activeCaseComparison.compounder">
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50/40 p-5 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="badge-pill bg-brand-700 text-white">Fundamental Value Compounder</span>
                            <button type="button" @click="loadCaseIntoMos(activeCaseComparison.compounder)" class="text-xs font-semibold text-brand-800 hover:underline">Simulasikan di Kalkulator &uarr;</button>
                        </div>
                        <h4 class="text-sm font-extrabold text-ink-950" x-text="activeCaseComparison.compounder.title"></h4>
                        <p class="text-xs text-ink-700 leading-relaxed" x-text="activeCaseComparison.compounder.description"></p>
                        <div class="grid grid-cols-2 gap-2 text-[11px] bg-white rounded-lg p-3 border border-emerald-100">
                            <div><span class="text-ink-500">Nilai Wajar:</span> <strong class="tabular-nums-mono text-brand-800" x-text="formatIDR(activeCaseComparison.compounder.fair_value_estimate)"></strong></div>
                            <div><span class="text-ink-500">Harga Beli:</span> <strong class="tabular-nums-mono" x-text="formatIDR(activeCaseComparison.compounder.market_price_peak)"></strong></div>
                            <div><span class="text-ink-500">PER / PBV:</span> <strong x-text="`${activeCaseComparison.compounder.financial_outcome_metrics.per_ratio} / ${activeCaseComparison.compounder.financial_outcome_metrics.pbv_ratio}`"></strong></div>
                            <div><span class="text-ink-500">Dividen:</span> <strong class="text-brand-800" x-text="activeCaseComparison.compounder.financial_outcome_metrics.dividend_history"></strong></div>
                        </div>
                        <p class="text-xs font-semibold text-emerald-950 bg-emerald-100/70 rounded-lg p-2.5" x-text="activeCaseComparison.compounder.financial_outcome_metrics.three_year_outcome"></p>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <div class="panel-card p-6 sm:p-7">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-6 space-y-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-rose-700">Audit Kewajaran Penawaran Investasi</p>
                <h3 class="text-lg font-extrabold tracking-tight text-ink-950">Detektor Anomali Imbal Hasil &amp; Indikasi Skema Ponzi</h3>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-ink-800 mb-1">Janji Imbal Hasil (%)</label>
                        <input type="number" min="0" max="500" step="0.1" x-model.number="redFlagReturnPct" class="input-field tabular-nums-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink-800 mb-1">Periode Pencairan</label>
                        <select x-model="redFlagPeriod" class="input-field">
                            <option value="daily">Harian</option>
                            <option value="weekly">Mingguan</option>
                            <option value="monthly">Bulanan</option>
                            <option value="yearly">Tahunan</option>
                        </select>
                    </div>
                </div>
                <div class="flex flex-wrap gap-4">
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-ink-700 cursor-pointer">
                        <input type="checkbox" x-model="redFlagGuaranteed" class="rounded border-ink-300 text-rose-600 focus:ring-rose-500">
                        Klaim "Tanpa Risiko / Pasti Untung"
                    </label>
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-ink-700 cursor-pointer">
                        <input type="checkbox" x-model="redFlagReferralBonus" class="rounded border-ink-300 text-rose-600 focus:ring-rose-500">
                        Skema Bonus Rekrutmen Anggota
                    </label>
                </div>
            </div>

            <div class="lg:col-span-6 rounded-xl border p-5 transition"
                 :class="redFlagResult.status === 'danger' ? 'border-rose-300 bg-rose-50/80' : (redFlagResult.status === 'warning' ? 'border-amber-300 bg-amber-50/80' : 'border-emerald-300 bg-emerald-50/70')">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider"
                          :class="redFlagResult.status === 'danger' ? 'text-rose-800' : (redFlagResult.status === 'warning' ? 'text-amber-800' : 'text-emerald-900')">
                        Hasil Evaluasi Risiko
                    </span>
                    <span class="tabular-nums-mono text-xs font-bold px-2.5 py-0.5 rounded-full bg-white border border-ink-200" x-text="`Ekuivalen ${redFlagResult.monthlyEquivalent}% / bln`"></span>
                </div>
                <p class="mt-2 text-lg font-extrabold"
                   :class="redFlagResult.status === 'danger' ? 'text-rose-950' : (redFlagResult.status === 'warning' ? 'text-amber-950' : 'text-emerald-950')"
                   x-text="redFlagResult.level"></p>
                <p class="mt-1.5 text-xs text-ink-700 leading-relaxed" x-text="redFlagResult.detail"></p>
            </div>
        </div>
    </div>

    <div class="panel-card p-6 sm:p-7 space-y-5">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-700">Ketahanan Multi-Dekade (30–50 Tahun)</p>
            <h2 class="mt-1 text-xl font-extrabold tracking-tight text-ink-950">Komparasi Investor Disiplin vs. Trader Tergesa-gesa</h2>
            <p class="mt-0.5 text-xs text-ink-600">Dampak akumulatif biaya transaksi bursa (0,15% beli + 0,25% jual) dan kesalahan membaca momentum akibat <em>loss aversion</em>.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-4 space-y-4">
                <div>
                    <div class="flex justify-between text-xs mb-1.5">
                        <label class="font-bold text-ink-800">Horison Multi-Dekade</label>
                        <span class="tabular-nums-mono font-extrabold text-brand-700" x-text="`${disciplineHorizonYears} Tahun`"></span>
                    </div>
                    <input type="range" min="30" max="50" step="1" x-model.number="disciplineHorizonYears" class="range-slider">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink-800 mb-1">Setoran Berkala Bulanan (IDR)</label>
                    <input type="number" min="100000" step="250000" x-model.number="disciplineMonthlyDca" class="input-field tabular-nums-mono">
                </div>
                <div>
                    <div class="flex justify-between text-xs mb-1.5">
                        <label class="font-bold text-ink-800">Beban Kesalahan Momentum</label>
                        <span class="tabular-nums-mono font-bold text-rose-700" x-text="`-${hastyLossAversionDragPct}% / thn`"></span>
                    </div>
                    <input type="range" min="1" max="10" step="0.5" x-model.number="hastyLossAversionDragPct" class="range-slider">
                </div>

                <div class="rounded-xl bg-ink-950 text-white p-4 space-y-2">
                    <div class="flex justify-between text-xs">
                        <span class="text-ink-300">Patient Compounder:</span>
                        <strong class="tabular-nums-mono text-brand-300" x-text="formatCompactIDR(patientVsHastyResult.endPatient)"></strong>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-ink-300">Hasty Trader (Net):</span>
                        <strong class="tabular-nums-mono text-rose-300" x-text="formatCompactIDR(patientVsHastyResult.endHasty)"></strong>
                    </div>
                    <div class="border-t border-white/15 pt-2 flex justify-between text-xs font-bold">
                        <span>Selisih Kekayaan Disiplin:</span>
                        <span class="tabular-nums-mono text-brand-400" x-text="`+${formatCompactIDR(patientVsHastyResult.wealthDifference)}`"></span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-8 h-72 relative">
                <canvas x-ref="patientVsHastyChart"></canvas>
            </div>
        </div>
    </div>

    <div class="panel-card p-6 sm:p-7 space-y-5">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Uji Ketahanan Krisis Historis IHSG</p>
                <h2 class="mt-1 text-xl font-extrabold tracking-tight text-ink-950">Mesin Waktu Siklus Krisis Pasar Modal Indonesia</h2>
                <p class="mt-0.5 text-xs text-ink-600">Simulasi portofolio pada guncangan 1998, 2008, dan 2020 untuk membandingkan sikap bertahan dengan DCA melawan penjualan panik.</p>
            </div>
            <div class="flex flex-wrap gap-1.5">
                <template x-for="(crisis, idx) in historicalCrises" :key="crisis.id">
                    <button type="button" @click="selectedCrisisIndex = idx"
                            class="rounded-xl px-3.5 py-2 text-xs font-semibold transition border"
                            :class="selectedCrisisIndex === idx ? 'bg-ink-950 text-white border-ink-950' : 'bg-white text-ink-700 border-ink-300 hover:bg-ink-50'"
                            x-text="`${crisis.period_year}`"></button>
                </template>
            </div>
        </div>

        <template x-if="activeCrisis">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-5 space-y-3">
                    <div class="rounded-xl border border-ink-200 bg-ink-50/70 p-4 space-y-2.5">
                        <h3 class="text-base font-extrabold text-ink-950" x-text="activeCrisis.crisis_name"></h3>
                        <div class="flex flex-wrap gap-2">
                            <span class="badge-pill bg-rose-100 text-rose-900" x-text="`Drawdown Maks: -${activeCrisis.ihsg_max_drawdown_pct}%`"></span>
                            <span class="badge-pill bg-emerald-100 text-emerald-900" x-text="`Pemulihan: ${activeCrisis.recovery_duration_months} Bulan`"></span>
                        </div>
                        <p class="text-xs text-ink-600 leading-relaxed" x-text="activeCrisis.context_data.macro_context"></p>
                        <p class="text-xs text-ink-800 font-medium leading-relaxed border-t border-ink-200 pt-2.5" x-text="activeCrisis.lesson_learned"></p>
                    </div>

                    <div class="rounded-xl border border-ink-200 p-4 space-y-2.5">
                        <p class="text-xs font-bold text-ink-800">Simulasi Keputusan Saat Krisis:</p>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" @click="crisisStrategy = 'stay_dca'"
                                    class="rounded-xl px-3 py-2 text-xs font-semibold border transition"
                                    :class="crisisStrategy === 'stay_dca' ? 'bg-brand-700 text-white border-brand-700' : 'bg-white text-ink-700 border-ink-300'">
                                Bertahan + DCA Rutin
                            </button>
                            <button type="button" @click="crisisStrategy = 'panic_sell'"
                                    class="rounded-xl px-3 py-2 text-xs font-semibold border transition"
                                    :class="crisisStrategy === 'panic_sell' ? 'bg-rose-700 text-white border-rose-700' : 'bg-white text-ink-700 border-ink-300'">
                                Bandingkan: Panik Jual
                            </button>
                        </div>
                        <p class="text-[11px] text-ink-600" x-text="activeCrisis.context_data.recovery_note"></p>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-3">
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <div class="rounded-xl border border-ink-200 bg-ink-50/70 p-3">
                            <p class="text-[11px] text-ink-500">Total Modal DCA</p>
                            <p class="tabular-nums-mono text-sm font-extrabold text-ink-950" x-text="formatIDR(crisisSimulation.totalCost)"></p>
                        </div>
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-3">
                            <p class="text-[11px] text-emerald-800">Nilai Akhir (DCA Disiplin)</p>
                            <p class="tabular-nums-mono text-sm font-extrabold text-emerald-950" x-text="formatIDR(crisisSimulation.endDca)"></p>
                        </div>
                        <div class="col-span-2 sm:col-span-1 rounded-xl border border-rose-200 bg-rose-50/70 p-3">
                            <p class="text-[11px] text-rose-800">Keunggulan vs Panik Jual</p>
                            <p class="tabular-nums-mono text-sm font-extrabold text-rose-950" x-text="`+${formatIDR(crisisSimulation.recoveryAlpha)}`"></p>
                        </div>
                    </div>
                    <div class="h-64 relative">
                        <canvas x-ref="crisisChart"></canvas>
                    </div>
                </div>
            </div>
        </template>

        <div class="flex justify-between pt-3 border-t border-ink-100">
            <button type="button" @click="setStage('compounding')" class="rounded-xl border border-ink-300 bg-white px-4 py-2 text-xs font-semibold text-ink-800 hover:bg-ink-100 transition">&larr; Kembali ke Compounding</button>
            <button type="button" @click="setStage('commitment')" class="rounded-xl bg-ink-950 px-5 py-2.5 text-xs sm:text-sm font-semibold text-white shadow-sm hover:bg-brand-800 transition">Lanjut: Pustaka, Kontrak &amp; Blueprint A4 &rarr;</button>
        </div>
    </div>
</div>

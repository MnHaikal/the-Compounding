<div class="space-y-6">
    <div class="panel-card p-6 sm:p-7">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-brand-700">Diagnosis Awal Ekosistem Ritel</p>
                <h2 class="mt-1 text-xl font-extrabold tracking-tight text-ink-950">Empat Faktor Struktural Erosi Kekayaan Investor Pemula</h2>
                <p class="mt-1 text-sm text-ink-600">Pemetaan risiko perilaku di pasar modal Indonesia sebelum Anda menyusun alokasi portofolio mandiri.</p>
            </div>
            <button type="button" @click="setStage('profiler')" class="shrink-0 rounded-xl border border-ink-300 bg-white px-4 py-2 text-xs font-semibold text-ink-800 hover:bg-ink-100 transition">
                Lanjut ke Profiler Aset &rarr;
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-xl border border-ink-200 bg-ink-50/50 p-4 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-ink-900">Jebakan Papan FCA</span>
                    <span class="h-2 w-2 rounded-full bg-rose-600"></span>
                </div>
                <p class="text-xs text-ink-600 leading-relaxed">Saham lapis ketiga yang naik karena rumor kerap berakhir di Papan Pemantauan Khusus (<em>Full Call Auction</em>), mengunci investor ritel sebagai <em>exit liquidity</em>.</p>
            </div>
            <div class="rounded-xl border border-ink-200 bg-ink-50/50 p-4 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-ink-900">Erosi Fee Overtrading</span>
                    <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                </div>
                <p class="text-xs text-ink-600 leading-relaxed">Transaksi harian tanpa keunggulan analitis menggerus modal lewat akumulasi fee beli 0,15%, fee jual 0,25%, dan pajak transaksi efek.</p>
            </div>
            <div class="rounded-xl border border-ink-200 bg-ink-50/50 p-4 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-ink-900">Kesenjangan Demografi</span>
                    <span class="h-2 w-2 rounded-full bg-sky-600"></span>
                </div>
                <p class="text-xs text-ink-600 leading-relaxed">Usia muda menunda karena modal kecil, sementara Sandwich Generation dan usia 40+ tertekan menjelang batas pensiun formal 56 tahun.</p>
            </div>
            <div class="rounded-xl border border-ink-200 bg-ink-50/50 p-4 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-ink-900">Liabilitas &amp; Inflasi Riil</span>
                    <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                </div>
                <p class="text-xs text-ink-600 leading-relaxed">Kenaikan pendapatan habis untuk barang konsumtif yang menyusut nilainya, sementara uang diam tergerus inflasi 3,5%–4% per tahun.</p>
            </div>
        </div>
    </div>

    <div class="panel-card p-6 sm:p-7">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-ink-200 pb-4 mb-6">
            <div>
                <h3 class="text-lg font-extrabold tracking-tight text-ink-950">Asesmen Awal Literasi &amp; Bias FOMO</h3>
                <p class="mt-0.5 text-xs text-ink-600">Jawab 5 skenario singkat berikut untuk mengukur baseline ketahanan perilaku Anda sebelum simulasi.</p>
            </div>
            <template x-if="preTestResult">
                <div class="flex items-center gap-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5">
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-emerald-800">Skor Baseline</p>
                        <p class="tabular-nums-mono text-sm font-extrabold text-emerald-950" x-text="`${preTestResult.score_correct} / ${preTestResult.total_questions} Benar`"></p>
                    </div>
                    <div class="border-l border-emerald-200 pl-4">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-ink-600">Indeks Bias FOMO</p>
                        <p class="tabular-nums-mono text-sm font-extrabold" :class="preTestResult.fomo_bias_score > 40 ? 'text-rose-700' : 'text-emerald-800'" x-text="`${preTestResult.fomo_bias_score}%`"></p>
                    </div>
                </div>
            </template>
        </div>

        <div class="space-y-4">
            <template x-for="(q, idx) in quizQuestions" :key="q.id">
                <div class="rounded-xl border border-ink-200 bg-ink-50/40 p-4 sm:p-5">
                    <p class="text-sm font-bold text-ink-900 leading-snug">
                        <span class="tabular-nums-mono text-brand-700 mr-1.5" x-text="`0${idx + 1}.`"></span>
                        <span x-text="q.prompt"></span>
                    </p>
                    <div class="mt-3.5 grid grid-cols-1 md:grid-cols-2 gap-2.5">
                        <template x-for="(optText, optKey) in q.options" :key="optKey">
                            <label class="flex items-start gap-2.5 rounded-xl border p-3 text-xs cursor-pointer transition"
                                   :class="preAnswers[q.id] === optKey ? 'border-brand-700 bg-brand-50/70 text-ink-950 font-semibold ring-1 ring-brand-700/20' : 'border-ink-200 bg-white text-ink-700 hover:border-ink-300'">
                                <input type="radio" :name="`pre_${q.id}`" :value="optKey" x-model="preAnswers[q.id]" class="mt-0.5 text-brand-700 focus:ring-brand-600">
                                <span><strong class="uppercase mr-1 text-ink-900" x-text="`${optKey}.`"></strong><span x-text="optText"></span></span>
                            </label>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
            <button type="button"
                    @click="submitQuiz('PRE_TEST')"
                    :disabled="quizSubmitting"
                    class="rounded-xl bg-brand-700 px-5 py-2.5 text-xs sm:text-sm font-semibold text-white shadow-sm hover:bg-brand-800 disabled:opacity-50 transition">
                <span x-show="!quizSubmitting">Simpan Hasil Asesmen Awal</span>
                <span x-show="quizSubmitting">Memproses Nilai...</span>
            </button>

            <button type="button" @click="setStage('profiler')" class="rounded-xl bg-ink-950 px-5 py-2.5 text-xs sm:text-sm font-semibold text-white hover:bg-ink-800 transition">
                Lanjut: Profiler Fase Kehidupan &rarr;
            </button>
        </div>
    </div>
</div>

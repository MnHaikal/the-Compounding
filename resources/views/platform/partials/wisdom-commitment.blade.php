<section id="komitmen" class="scroll-mt-24 space-y-8">
    <div class="border-b border-slate-200 pb-4">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E]">Langkah 5 &bull; Pustaka, Uji Akhir &amp; Cetak Blueprint</p>
        <h2 class="mt-0.5 font-serif text-3xl font-semibold tracking-tight text-slate-900">Ringkasan Prinsip, Evaluasi &amp; Peta Finansial A4</h2>
    </div>

    <div class="wealth-panel p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200 pb-4">
            <h3 class="font-serif text-xl font-semibold text-slate-900">Intisari 3 Buku Klasik</h3>
            <div class="flex flex-wrap gap-1.5">
                <button type="button" @click="activeBookTab = 'graham'" class="h-10 rounded-lg px-3.5 text-xs sm:text-sm font-semibold transition" :class="activeBookTab === 'graham' ? 'bg-[#0F3D3E] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'">The Intelligent Investor</button>
                <button type="button" @click="activeBookTab = 'buffett'" class="h-10 rounded-lg px-3.5 text-xs sm:text-sm font-semibold transition" :class="activeBookTab === 'buffett' ? 'bg-[#0F3D3E] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'">Essays of Warren Buffett</button>
                <button type="button" @click="activeBookTab = 'housel'" class="h-10 rounded-lg px-3.5 text-xs sm:text-sm font-semibold transition" :class="activeBookTab === 'housel' ? 'bg-[#0F3D3E] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'">Psychology of Money</button>
            </div>
        </div>

        <div x-show="activeBookTab === 'graham'" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-7 space-y-2 text-sm text-slate-700">
                <p class="text-xs font-semibold uppercase text-[#0F3D3E]">Benjamin Graham</p>
                <p class="font-serif text-lg font-semibold text-slate-900">Mr. Market &amp; Margin of Safety</p>
                <p>Harga harian pasar mencerminkan emosi sesaat. Beli bisnis sehat saat pasar panik memberi diskon besar dari nilai wajarnya.</p>
            </div>
            <div class="lg:col-span-5 wealth-subpanel p-4 space-y-2.5">
                <div class="flex justify-between text-xs font-medium text-slate-700">
                    <span>Uji Suasana Hati Pasar</span>
                    <span class="num-tabular font-bold" x-text="`Skor ${mrMarketMood}`"></span>
                </div>
                <input type="range" min="-50" max="50" step="5" x-model.number="mrMarketMood" class="range-slider">
                <div class="rounded-md border p-2.5 text-xs"
                     :class="mrMarketAdvice.tone === 'safe' ? 'border-emerald-200 bg-[#ecfdf5] text-[#065f46]' : (mrMarketAdvice.tone === 'danger' ? 'border-red-200 bg-red-50 text-red-900' : 'border-amber-200 bg-amber-50 text-amber-900')">
                    <p class="font-semibold" x-text="mrMarketAdvice.badge"></p>
                    <p class="mt-0.5 text-slate-700" x-text="mrMarketAdvice.advice"></p>
                </div>
            </div>
        </div>

        <div x-show="activeBookTab === 'buffett'" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-slate-700">
            <div class="wealth-subpanel p-4 space-y-1">
                <p class="font-semibold text-slate-900">Lingkar Kompetensi</p>
                <p class="text-xs text-slate-600">Hanya taruh modal pada bisnis yang cara menghasilkan uangnya benar-benar kamu pahami.</p>
            </div>
            <div class="wealth-subpanel p-4 space-y-1">
                <p class="font-semibold text-slate-900">Parit Ekonomi (Economic Moat)</p>
                <p class="text-xs text-slate-600">Pilih bisnis dengan merek atau efisiensi biaya yang sulit ditiru pesaing selama puluhan tahun.</p>
            </div>
        </div>

        <div x-show="activeBookTab === 'housel'" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-slate-700">
            <div class="wealth-subpanel p-4 space-y-1">
                <p class="font-semibold text-slate-900">Rasa Cukup ("Enough")</p>
                <p class="text-xs text-slate-600">Jangan mempertaruhkan keamanan keluarga demi mengejar untung instan yang tidak masuk akal.</p>
            </div>
            <div class="wealth-subpanel p-4 space-y-1">
                <p class="font-semibold text-slate-900">Daya Tahan Mental</p>
                <p class="text-xs text-slate-600">Bantalan kas di RDPU/SBN membuatmu tetap tenang dan tidak menjual aset saat pasar badai.</p>
            </div>
        </div>
    </div>

    <div class="wealth-panel p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200 pb-4">
            <div>
                <h3 class="font-serif text-xl font-semibold text-slate-900">Uji Pemahaman: Pre-Test vs. Post-Test</h3>
                <p class="text-xs text-slate-600">Post-Test memakai 5 skenario baru untuk mengukur pemahaman nyata, bukan hafalan.</p>
            </div>
            <div class="inline-flex rounded-lg border border-slate-200 bg-slate-100 p-1">
                <button type="button" @click="quizActiveTab = 'pre'" class="h-10 rounded-md px-3.5 text-xs sm:text-sm font-semibold transition" :class="quizActiveTab === 'pre' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600'">Pre-Test</button>
                <button type="button" @click="quizActiveTab = 'post'" class="h-10 rounded-md px-3.5 text-xs sm:text-sm font-semibold transition" :class="quizActiveTab === 'post' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600'">Post-Test</button>
            </div>
        </div>

        <template x-if="literacyDelta">
            <div class="rounded-lg border border-emerald-200 bg-[#ecfdf5] p-3.5 flex flex-wrap items-center justify-between gap-3 text-sm num-tabular">
                <span class="font-semibold text-[#065f46]">Peningkatan Skor: <strong x-text="`${preTestResult.score_correct}/5 → ${postTestResult.score_correct}/5`"></strong></span>
                <span class="font-semibold text-[#059669]" x-text="`Penurunan Bias FOMO: ${literacyDelta.fomoReduction >= 0 ? `-${literacyDelta.fomoReduction}%` : `+${Math.abs(literacyDelta.fomoReduction)}%`}`"></span>
            </div>
        </template>

        <div x-show="quizActiveTab === 'pre'" class="space-y-3">
            <template x-for="(q, idx) in preQuizQuestions" :key="`pre_${q.id}`">
                <div class="wealth-subpanel p-4">
                    <p class="text-sm font-medium text-slate-900"><span class="num-tabular font-bold text-[#0F3D3E] mr-1" x-text="`0${idx + 1}.`"></span><span x-text="q.prompt"></span></p>
                    <div class="mt-2.5 grid grid-cols-1 md:grid-cols-2 gap-2">
                        <template x-for="(optText, optKey) in q.options" :key="`pre_${q.id}_${optKey}`">
                            <label class="flex items-start gap-2 rounded-lg border p-2.5 text-xs sm:text-sm cursor-pointer transition"
                                   :class="preAnswers[q.id] === optKey ? 'border-[#0F3D3E] bg-white font-medium text-slate-900 ring-1 ring-[#0F3D3E]' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300'">
                                <input type="radio" :name="`pre_${q.id}`" :value="optKey" x-model="preAnswers[q.id]" class="mt-0.5 text-[#0F3D3E] focus:ring-[#0F3D3E]">
                                <span><strong class="uppercase mr-1" x-text="`${optKey}.`"></strong><span x-text="optText"></span></span>
                            </label>
                        </template>
                    </div>
                    <template x-if="getQuestionBreakdown(preTestResult, q.id)">
                        <div class="mt-2.5 rounded-md border p-2.5 text-xs"
                             :class="getQuestionBreakdown(preTestResult, q.id).is_correct ? 'border-emerald-200 bg-[#ecfdf5] text-[#065f46]' : 'border-red-200 bg-red-50 text-red-900'">
                            <span class="font-semibold" x-text="getQuestionBreakdown(preTestResult, q.id).is_correct ? 'Tepat. ' : `Kurang tepat (benar: ${getQuestionBreakdown(preTestResult, q.id).correct.toUpperCase()}). `"></span>
                            <span class="text-slate-700" x-text="getQuestionBreakdown(preTestResult, q.id).explanation"></span>
                        </div>
                    </template>
                </div>
            </template>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <button type="button" @click="submitQuiz('PRE_TEST')" :disabled="quizSubmitting" class="wealth-btn-primary">Simpan Pre-Test</button>
                <template x-if="preTestResult">
                    <span class="text-xs font-semibold text-slate-700 num-tabular" x-text="`Skor: ${preTestResult.score_correct}/5 • Bias FOMO ${preTestResult.fomo_bias_score}%`"></span>
                </template>
            </div>
        </div>

        <div x-show="quizActiveTab === 'post'" class="space-y-3">
            <template x-for="(q, idx) in postQuizQuestions" :key="`post_${q.id}`">
                <div class="wealth-subpanel p-4">
                    <p class="text-sm font-medium text-slate-900"><span class="num-tabular font-bold text-[#0F3D3E] mr-1" x-text="`0${idx + 1}.`"></span><span x-text="q.prompt"></span></p>
                    <div class="mt-2.5 grid grid-cols-1 md:grid-cols-2 gap-2">
                        <template x-for="(optText, optKey) in q.options" :key="`post_${q.id}_${optKey}`">
                            <label class="flex items-start gap-2 rounded-lg border p-2.5 text-xs sm:text-sm cursor-pointer transition"
                                   :class="postAnswers[q.id] === optKey ? 'border-[#0F3D3E] bg-white font-medium text-slate-900 ring-1 ring-[#0F3D3E]' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300'">
                                <input type="radio" :name="`post_${q.id}`" :value="optKey" x-model="postAnswers[q.id]" class="mt-0.5 text-[#0F3D3E] focus:ring-[#0F3D3E]">
                                <span><strong class="uppercase mr-1" x-text="`${optKey}.`"></strong><span x-text="optText"></span></span>
                            </label>
                        </template>
                    </div>
                    <template x-if="getQuestionBreakdown(postTestResult, q.id)">
                        <div class="mt-2.5 rounded-md border p-2.5 text-xs"
                             :class="getQuestionBreakdown(postTestResult, q.id).is_correct ? 'border-emerald-200 bg-[#ecfdf5] text-[#065f46]' : 'border-red-200 bg-red-50 text-red-900'">
                            <span class="font-semibold" x-text="getQuestionBreakdown(postTestResult, q.id).is_correct ? 'Tepat. ' : `Kurang tepat (benar: ${getQuestionBreakdown(postTestResult, q.id).correct.toUpperCase()}). `"></span>
                            <span class="text-slate-700" x-text="getQuestionBreakdown(postTestResult, q.id).explanation"></span>
                        </div>
                    </template>
                </div>
            </template>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <button type="button" @click="submitQuiz('POST_TEST')" :disabled="quizSubmitting" class="wealth-btn-primary">Simpan Post-Test</button>
                <template x-if="postTestResult">
                    <span class="text-xs font-semibold text-[#059669] num-tabular" x-text="`Skor Akhir: ${postTestResult.score_correct}/5 • Bias FOMO ${postTestResult.fomo_bias_score}%`"></span>
                </template>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-6 wealth-panel p-6 space-y-4">
            <h3 class="font-serif text-xl font-semibold text-slate-900">Komitmen Anti-Panik &amp; Cetak A4</h3>

            <div>
                <label for="bp-label" class="block text-xs font-medium text-slate-700 mb-1">Judul Peta Finansial</label>
                <input id="bp-label" type="text" x-model="blueprintLabel" maxlength="100" class="wealth-input">
            </div>

            <div>
                <label for="bp-signer" class="block text-xs font-medium text-slate-700 mb-1">Nama Lengkapmu</label>
                <input id="bp-signer" type="text" x-model="contractSignerName" maxlength="120" class="wealth-input" placeholder="Ketik nama lengkap">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <span class="text-xs font-medium text-slate-700">Tanda Tangan Digital</span>
                    <button type="button" @click="clearSignatureCanvas()" class="text-xs font-semibold text-[#DC2626] hover:underline">Bersihkan</button>
                </div>
                <canvas x-ref="signaturePad" width="460" height="110" class="w-full h-24 rounded-lg border border-dashed border-slate-300 bg-[#F8FAFC] cursor-crosshair touch-none"></canvas>
            </div>

            <div class="flex flex-wrap gap-2">
                <button type="button" @click="signBehavioralContract()" class="wealth-btn-secondary">
                    <span x-text="contractSigned ? 'Komitmen Disahkan' : 'Sahkan Komitmen'"></span>
                </button>
                @auth
                    <button type="button" @click="saveBlueprintToServer()" :disabled="savingBlueprint" class="wealth-btn-primary">
                        <span x-show="!savingBlueprint">Simpan ke Akun</span>
                        <span x-show="savingBlueprint">Menyimpan...</span>
                    </button>
                @else
                    <a href="{{ route('login') }}" class="wealth-btn-primary">Masuk untuk Simpan</a>
                @endauth
                <a :href="guestPrintUrl" target="_blank" rel="noopener" class="wealth-btn-secondary">Cetak Peta A4</a>
            </div>

            @auth
                <div class="border-t border-slate-200 pt-3 space-y-2" x-show="savedBlueprints.length > 0">
                    <p class="text-xs font-semibold uppercase text-slate-500">Tersimpan</p>
                    <template x-for="bp in savedBlueprints" :key="bp.id">
                        <div class="wealth-subpanel p-3 flex items-center justify-between gap-2 text-xs">
                            <div>
                                <p class="font-semibold text-slate-900" x-text="bp.blueprint_label"></p>
                                <p class="text-slate-600 num-tabular" x-text="`Usia ${bp.profile_age} • ${formatCompactIDR(bp.monthly_budget)}/bln`"></p>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <a :href="bp.print_url" target="_blank" rel="noopener" class="font-semibold text-[#0F3D3E] hover:underline">Cetak</a>
                                <button type="button" @click="deleteBlueprint(bp.id)" class="font-semibold text-[#DC2626] hover:underline">Hapus</button>
                            </div>
                        </div>
                    </template>
                </div>
            @endauth
        </div>

        <div class="lg:col-span-6 wealth-panel p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-serif text-xl font-semibold text-slate-900">Pelacak Kebiasaan Bulanan</h3>
                <span class="num-tabular text-base font-bold text-[#059669]" x-text="`${disciplineSummary.current_streak} Bln Konsisten`"></span>
            </div>

            @auth
                <div class="grid grid-cols-3 gap-2.5 text-center num-tabular text-xs">
                    <div class="wealth-subpanel p-2.5">
                        <p class="text-slate-500">Kepatuhan</p>
                        <p class="text-sm font-bold text-[#059669]" x-text="`${disciplineSummary.compliance_rate_pct}%`"></p>
                    </div>
                    <div class="wealth-subpanel p-2.5">
                        <p class="text-slate-500">Total Setor</p>
                        <p class="text-sm font-bold text-slate-900" x-text="formatCompactIDR(disciplineSummary.total_nominal_invested)"></p>
                    </div>
                    <div class="wealth-subpanel p-2.5">
                        <p class="text-slate-500">Setor Tenang</p>
                        <p class="text-sm font-bold text-slate-900" x-text="`${disciplineSummary.emotion_counts?.Tenang ?? 0}x`"></p>
                    </div>
                </div>

                <div class="wealth-subpanel p-3 space-y-1.5" x-show="emotionalAuditStats.total > 0">
                    <div class="flex justify-between text-xs font-semibold text-slate-700">
                        <span>Audit Emosi</span>
                        <span class="num-tabular text-[#059669]" x-text="`${emotionalAuditStats.tenangPct}% Tenang`"></span>
                    </div>
                    <div class="flex h-2.5 w-full overflow-hidden rounded border border-slate-200">
                        <div class="bg-[#059669]" :style="`width: ${emotionalAuditStats.tenangPct}%`"></div>
                        <div class="bg-[#D97706]" :style="`width: ${emotionalAuditStats.cemasPct}%`"></div>
                        <div class="bg-slate-400" :style="`width: ${emotionalAuditStats.serakahPct}%`"></div>
                        <div class="bg-[#DC2626]" :style="`width: ${emotionalAuditStats.fomoPct}%`"></div>
                    </div>
                </div>

                <div class="wealth-subpanel p-3.5 space-y-2.5">
                    <div class="grid grid-cols-2 gap-2.5">
                        <input type="date" x-model="newLog.log_date" class="wealth-input text-xs">
                        <input type="number" min="10000" step="50000" x-model.number="newLog.nominal_invested" class="wealth-input num-tabular text-xs" placeholder="Nominal Rp">
                        <select x-model="newLog.target_asset_class" class="wealth-input text-xs">
                            <option value="RDPU">RDPU</option>
                            <option value="SBN">SBN Ritel</option>
                            <option value="GOLD">Emas</option>
                            <option value="INDEX_STOCK">Indeks / Saham</option>
                        </select>
                        <select x-model="newLog.emotional_state" class="wealth-input text-xs">
                            <option value="Tenang">Tenang</option>
                            <option value="Cemas">Cemas</option>
                            <option value="Serakah">Serakah</option>
                            <option value="FOMO">FOMO</option>
                        </select>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <label class="inline-flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                            <input type="checkbox" x-model="newLog.disciplined_status" class="h-4 w-4 rounded border-slate-300 text-[#0F3D3E]">
                            Sesuai rencana
                        </label>
                        <button type="button" @click="addDisciplineLog()" :disabled="savingLog" class="wealth-btn-primary h-10 text-xs">Catat</button>
                    </div>
                </div>

                <div class="max-h-48 overflow-y-auto space-y-1.5 pr-1">
                    <template x-for="item in disciplineLogs" :key="item.id">
                        <div class="rounded-lg border border-slate-200 bg-white p-2.5 flex items-center justify-between gap-2 text-xs">
                            <div>
                                <p class="text-slate-500 num-tabular"><span x-text="item.log_date_formatted"></span> &bull; <span x-text="item.target_asset_class"></span> &bull; <span x-text="item.emotional_state"></span></p>
                                <p class="font-bold text-slate-900 num-tabular" x-text="formatIDR(item.nominal_invested)"></p>
                            </div>
                            <button type="button" @click="deleteDisciplineLog(item.id)" class="font-semibold text-[#DC2626] hover:underline">Hapus</button>
                        </div>
                    </template>
                </div>
            @else
                <div class="wealth-subpanel p-5 text-center space-y-3">
                    <p class="text-sm font-medium text-slate-900">Masuk untuk Mencatat Kebiasaan Bulanan</p>
                    <div class="flex justify-center gap-2.5">
                        <a href="{{ route('login') }}" class="wealth-btn-primary">Masuk / Demo</a>
                        <a href="{{ route('register') }}" class="wealth-btn-secondary">Daftar</a>
                    </div>
                </div>
            @endauth
        </div>
    </div>

    <div class="wealth-panel p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 text-xs sm:text-sm text-slate-700">
        <span class="font-semibold text-slate-900 shrink-0">3 Langkah Legal Memulai:</span>
        <div class="flex flex-wrap gap-x-6 gap-y-1.5">
            <span><strong>1.</strong> Pilih aplikasi berizin OJK</span>
            <span><strong>2.</strong> Pisahkan RDPU &amp; SBN Ritel</span>
            <span><strong>3.</strong> Setor rutin awal bulan</span>
        </div>
    </div>
</section>

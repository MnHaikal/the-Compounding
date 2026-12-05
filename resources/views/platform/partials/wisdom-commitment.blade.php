<section id="komitmen" class="scroll-mt-24 space-y-8">
    <div class="border-b border-slate-200 pb-5 max-w-3xl">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E]">Langkah 5 &bull; Pustaka, Uji Pemahaman &amp; Peta Finansial</p>
        <h2 class="mt-1 font-serif text-3xl font-semibold tracking-tight text-slate-900">Bekali Pikiranmu, Sahkan Komitmen, dan Cetak Rencanamu</h2>
        <p class="mt-2 text-base text-slate-600">
            Ringkasan prinsip tiga buku investasi paling berpengaruh di dunia, kuis pengukur penurunan bias FOMO, serta dokumen Peta Finansial 1-Halaman.
        </p>
    </div>

    <div class="wealth-panel p-6 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <h3 class="font-serif text-2xl font-semibold text-slate-900">Intisari 3 Buku Klasik Investasi</h3>
                <p class="text-sm text-slate-600">Diterjemahkan ke dalam bahasa praktis untuk investor Indonesia.</p>
            </div>
            <div class="flex flex-wrap gap-1.5">
                <button type="button" @click="activeBookTab = 'graham'" class="h-11 rounded-lg px-4 text-sm font-semibold transition" :class="activeBookTab === 'graham' ? 'bg-[#0F3D3E] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'">The Intelligent Investor</button>
                <button type="button" @click="activeBookTab = 'buffett'" class="h-11 rounded-lg px-4 text-sm font-semibold transition" :class="activeBookTab === 'buffett' ? 'bg-[#0F3D3E] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'">Essays of Warren Buffett</button>
                <button type="button" @click="activeBookTab = 'housel'" class="h-11 rounded-lg px-4 text-sm font-semibold transition" :class="activeBookTab === 'housel' ? 'bg-[#0F3D3E] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'">Psychology of Money</button>
            </div>
        </div>

        <div x-show="activeBookTab === 'graham'" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 space-y-3 text-base text-slate-700">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E]">Benjamin Graham</p>
                <h4 class="font-serif text-xl font-semibold text-slate-900">Konsep Mr. Market &amp; Margin of Safety</h4>
                <p class="leading-relaxed">Bayangkan pasar saham sebagai rekan bisnis bernama <strong>Mr. Market</strong> yang suasana hatinya berubah-ubah setiap hari. Tugasmu bukan mengikuti emosinya, melainkan membeli bisnis sehat saat Mr. Market sedang panik menawarkan harga diskon.</p>
                <p class="leading-relaxed">Selalu sisakan <strong>Margin of Safety</strong> (diskon keamanan) agar uangmu tetap aman meski perkiraan bisnis meleset sedikit.</p>
            </div>
            <div class="lg:col-span-5 wealth-subpanel p-5 space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="font-medium text-slate-800">Uji Suasana Hati Pasar:</span>
                    <span class="num-tabular font-bold text-slate-900" x-text="`Skor ${mrMarketMood}`"></span>
                </div>
                <input type="range" min="-50" max="50" step="5" x-model.number="mrMarketMood" class="range-slider">
                <div class="flex justify-between text-xs text-slate-500">
                    <span>-50 (Panik)</span>
                    <span>0 (Normal)</span>
                    <span>+50 (Euforia)</span>
                </div>
                <div class="rounded-lg border p-3.5 text-sm"
                     :class="mrMarketAdvice.tone === 'safe' ? 'border-emerald-200 bg-[#ecfdf5] text-[#065f46]' : (mrMarketAdvice.tone === 'danger' ? 'border-red-200 bg-red-50 text-red-900' : 'border-amber-200 bg-amber-50 text-amber-900')">
                    <p class="font-semibold" x-text="mrMarketAdvice.badge"></p>
                    <p class="mt-1 text-slate-700" x-text="mrMarketAdvice.advice"></p>
                </div>
            </div>
        </div>

        <div x-show="activeBookTab === 'buffett'" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-5 space-y-2">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E]">Warren Buffett</p>
                <h4 class="font-serif text-2xl font-semibold text-slate-900">Pahami Bisnisnya &amp; Cari Parit Ekonomi (Economic Moat)</h4>
                <p class="text-base text-slate-600 leading-relaxed">Jangan menaruh uang di perusahaan yang kamu sendiri tidak mengerti bagaimana cara kerjanya menghasilkan laba.</p>
            </div>
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-slate-700">
                <div class="wealth-subpanel p-4 space-y-1.5">
                    <p class="font-semibold text-slate-900">Lingkar Kompetensi (Circle of Competence)</p>
                    <p class="leading-relaxed">Fokus pada industri yang produknya kamu kenal dan pakai sehari-hari, lalu cek apakah laporan kasnya sehat.</p>
                </div>
                <div class="wealth-subpanel p-4 space-y-1.5">
                    <p class="font-semibold text-slate-900">Keunggulan Berkelanjutan (Economic Moat)</p>
                    <p class="leading-relaxed">Pilih perusahaan dengan merek kuat, jaringan luas, atau biaya paling efisien yang sulit ditiru pesaing selama 10–20 tahun.</p>
                </div>
            </div>
        </div>

        <div x-show="activeBookTab === 'housel'" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-5 space-y-2">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E]">Morgan Housel</p>
                <h4 class="font-serif text-2xl font-semibold text-slate-900">Kekayaan Sejati Adalah Kebebasan Mengatur Waktumu</h4>
                <p class="text-base text-slate-600 leading-relaxed">Menjadi kaya butuh keberanian bertumbuh; tetap kaya butuh kerendahan hati dan bantalan dana darurat.</p>
            </div>
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-slate-700">
                <div class="wealth-subpanel p-4 space-y-1.5">
                    <p class="font-semibold text-slate-900">Mengelola Rasa Cukup ("Enough")</p>
                    <p class="leading-relaxed">Jangan mempertaruhkan kebutuhan pokok keluarga demi mengejar keuntungan instan yang tidak kamu butuhkan.</p>
                </div>
                <div class="wealth-subpanel p-4 space-y-1.5">
                    <p class="font-semibold text-slate-900">Daya Tahan Psikologis</p>
                    <p class="leading-relaxed">Menyisihkan porsi RDPU dan SBN memastikan kamu tetap tenang tidur nyenyak saat pasar saham sedang bergejolak.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="wealth-panel p-6 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <h3 class="font-serif text-2xl font-semibold text-slate-900">Uji Pemahaman: Pre-Test vs. Post-Test (5 Pertanyaan)</h3>
                <p class="text-sm text-slate-600">Bandingkan skormu sebelum dan sesudah menjelajahi panduan ini untuk melihat penurunan bias FOMO.</p>
            </div>
            <div class="inline-flex rounded-lg border border-slate-200 bg-slate-100 p-1">
                <button type="button" @click="quizActiveTab = 'pre'" class="h-11 rounded-md px-4 text-sm font-semibold transition" :class="quizActiveTab === 'pre' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600'">Pre-Test (Awal)</button>
                <button type="button" @click="quizActiveTab = 'post'" class="h-11 rounded-md px-4 text-sm font-semibold transition" :class="quizActiveTab === 'post' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600'">Post-Test (Akhir)</button>
            </div>
        </div>

        <template x-if="literacyDelta">
            <div class="rounded-lg border border-emerald-200 bg-[#ecfdf5] p-4 flex flex-wrap items-center justify-between gap-4 text-sm">
                <span class="font-semibold text-[#065f46]">Peningkatan Literasi Tercatat:</span>
                <div class="flex gap-6 num-tabular">
                    <span>Skor Benar: <strong x-text="`${preTestResult.score_correct}/5 ke ${postTestResult.score_correct}/5`"></strong></span>
                    <span>Penurunan Bias FOMO: <strong class="text-[#059669]" x-text="literacyDelta.fomoReduction >= 0 ? `-${literacyDelta.fomoReduction}%` : `+${Math.abs(literacyDelta.fomoReduction)}%`"></strong></span>
                </div>
            </div>
        </template>

        <div x-show="quizActiveTab === 'pre'" class="space-y-4">
            <template x-for="(q, idx) in preQuizQuestions" :key="`pre_${q.id}`">
                <div class="wealth-subpanel p-4">
                    <p class="text-base font-medium text-slate-900"><span class="num-tabular font-bold text-[#0F3D3E] mr-1.5" x-text="`0${idx + 1}.`"></span><span x-text="q.prompt"></span></p>
                    <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-2.5">
                        <template x-for="(optText, optKey) in q.options" :key="`pre_${q.id}_${optKey}`">
                            <label class="flex items-start gap-2.5 rounded-lg border p-3 text-sm cursor-pointer transition"
                                   :class="preAnswers[q.id] === optKey ? 'border-[#0F3D3E] bg-white font-medium text-slate-900 ring-1 ring-[#0F3D3E]' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300'">
                                <input type="radio" :name="`pre_${q.id}`" :value="optKey" x-model="preAnswers[q.id]" class="mt-1 text-[#0F3D3E] focus:ring-[#0F3D3E]">
                                <span><strong class="uppercase mr-1" x-text="`${optKey}.`"></strong><span x-text="optText"></span></span>
                            </label>
                        </template>
                    </div>
                    <template x-if="getQuestionBreakdown(preTestResult, q.id)">
                        <div class="mt-3 rounded-lg border p-3 text-sm"
                             :class="getQuestionBreakdown(preTestResult, q.id).is_correct ? 'border-emerald-200 bg-[#ecfdf5] text-[#065f46]' : 'border-red-200 bg-red-50 text-red-900'">
                            <p class="font-semibold" x-text="getQuestionBreakdown(preTestResult, q.id).is_correct ? 'Jawabanmu Tepat.' : `Kurang Tepat (Jawaban benar: ${getQuestionBreakdown(preTestResult, q.id).correct.toUpperCase()}).`"></p>
                            <p class="mt-0.5 text-slate-700" x-text="getQuestionBreakdown(preTestResult, q.id).explanation"></p>
                        </div>
                    </template>
                </div>
            </template>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <button type="button" @click="submitQuiz('PRE_TEST')" :disabled="quizSubmitting" class="wealth-btn-primary">Simpan Skor Pre-Test</button>
                <template x-if="preTestResult">
                    <span class="text-sm font-medium text-slate-700 num-tabular" x-text="`Skor Pre-Test: ${preTestResult.score_correct}/5 Benar • Bias FOMO ${preTestResult.fomo_bias_score}%`"></span>
                </template>
            </div>
        </div>

        <div x-show="quizActiveTab === 'post'" class="space-y-4">
            <template x-for="(q, idx) in postQuizQuestions" :key="`post_${q.id}`">
                <div class="wealth-subpanel p-4">
                    <p class="text-base font-medium text-slate-900"><span class="num-tabular font-bold text-[#0F3D3E] mr-1.5" x-text="`0${idx + 1}.`"></span><span x-text="q.prompt"></span></p>
                    <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-2.5">
                        <template x-for="(optText, optKey) in q.options" :key="`post_${q.id}_${optKey}`">
                            <label class="flex items-start gap-2.5 rounded-lg border p-3 text-sm cursor-pointer transition"
                                   :class="postAnswers[q.id] === optKey ? 'border-[#0F3D3E] bg-white font-medium text-slate-900 ring-1 ring-[#0F3D3E]' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300'">
                                <input type="radio" :name="`post_${q.id}`" :value="optKey" x-model="postAnswers[q.id]" class="mt-1 text-[#0F3D3E] focus:ring-[#0F3D3E]">
                                <span><strong class="uppercase mr-1" x-text="`${optKey}.`"></strong><span x-text="optText"></span></span>
                            </label>
                        </template>
                    </div>
                    <template x-if="getQuestionBreakdown(postTestResult, q.id)">
                        <div class="mt-3 rounded-lg border p-3 text-sm"
                             :class="getQuestionBreakdown(postTestResult, q.id).is_correct ? 'border-emerald-200 bg-[#ecfdf5] text-[#065f46]' : 'border-red-200 bg-red-50 text-red-900'">
                            <p class="font-semibold" x-text="getQuestionBreakdown(postTestResult, q.id).is_correct ? 'Jawabanmu Tepat.' : `Kurang Tepat (Jawaban benar: ${getQuestionBreakdown(postTestResult, q.id).correct.toUpperCase()}).`"></p>
                            <p class="mt-0.5 text-slate-700" x-text="getQuestionBreakdown(postTestResult, q.id).explanation"></p>
                        </div>
                    </template>
                </div>
            </template>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <button type="button" @click="submitQuiz('POST_TEST')" :disabled="quizSubmitting" class="wealth-btn-primary">Simpan Skor Post-Test</button>
                <template x-if="postTestResult">
                    <span class="text-sm font-medium text-[#059669] num-tabular" x-text="`Skor Post-Test: ${postTestResult.score_correct}/5 Benar • Bias FOMO ${postTestResult.fomo_bias_score}%`"></span>
                </template>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-6 wealth-panel p-6 space-y-5">
            <div>
                <h3 class="font-serif text-2xl font-semibold text-slate-900">Komitmen Anti-Panik &amp; Cetak Peta Finansial</h3>
                <p class="mt-1 text-sm text-slate-600">Tandatangani perjanjian dengan dirimu sendiri untuk tidak menjual aset saat pasar turun, lalu cetak ringkasan 1-halaman (A4).</p>
            </div>

            <div>
                <label for="bp-label" class="block text-sm font-medium text-slate-800 mb-1.5">Judul Peta Finansial</label>
                <input id="bp-label" type="text" x-model="blueprintLabel" maxlength="100" class="wealth-input">
            </div>

            <div>
                <label for="bp-signer" class="block text-sm font-medium text-slate-800 mb-1.5">Nama Lengkapmu</label>
                <input id="bp-signer" type="text" x-model="contractSignerName" maxlength="120" class="wealth-input" placeholder="Ketik nama lengkap untuk pengesahan">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-sm font-medium text-slate-800">Tanda Tangan Digital</span>
                    <button type="button" @click="clearSignatureCanvas()" class="text-xs font-semibold text-[#DC2626] hover:underline">Bersihkan</button>
                </div>
                <canvas x-ref="signaturePad" width="460" height="120" class="w-full h-28 rounded-lg border border-dashed border-slate-300 bg-[#F8FAFC] cursor-crosshair touch-none"></canvas>
            </div>

            <div class="flex flex-wrap gap-2.5">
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

                <a :href="guestPrintUrl" target="_blank" rel="noopener" class="wealth-btn-secondary">
                    Cetak Peta A4
                </a>
            </div>

            @auth
                <div class="border-t border-slate-200 pt-4 space-y-2.5" x-show="savedBlueprints.length > 0">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Peta Finansial Tersimpan</p>
                    <template x-for="bp in savedBlueprints" :key="bp.id">
                        <div class="wealth-subpanel p-3.5 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-slate-900" x-text="bp.blueprint_label"></p>
                                <p class="text-xs text-slate-600 num-tabular" x-text="`Usia ${bp.profile_age} thn (${bp.burden_label}) • ${formatCompactIDR(bp.monthly_budget)}/bln`"></p>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <a :href="bp.print_url" target="_blank" rel="noopener" class="text-xs font-semibold text-[#0F3D3E] hover:underline">Cetak A4</a>
                                <button type="button" @click="deleteBlueprint(bp.id)" class="text-xs font-semibold text-[#DC2626] hover:underline">Hapus</button>
                            </div>
                        </div>
                    </template>
                </div>
            @endauth
        </div>

        <div class="lg:col-span-6 wealth-panel p-6 space-y-5">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-serif text-2xl font-semibold text-slate-900">Pelacak Kebiasaan Bulanan</h3>
                    <p class="text-sm text-slate-600">Catat setoran rutin dan kondisi emosimu setiap bulan.</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-slate-500">Konsistensi</p>
                    <p class="num-tabular text-xl font-bold text-[#059669]" x-text="`${disciplineSummary.current_streak} Bulan`"></p>
                </div>
            </div>

            @auth
                <div class="grid grid-cols-3 gap-3 text-center num-tabular">
                    <div class="wealth-subpanel p-3">
                        <p class="text-xs text-slate-500">Kepatuhan</p>
                        <p class="text-base font-bold text-[#059669]" x-text="`${disciplineSummary.compliance_rate_pct}%`"></p>
                    </div>
                    <div class="wealth-subpanel p-3">
                        <p class="text-xs text-slate-500">Total Setoran</p>
                        <p class="text-base font-bold text-slate-900" x-text="formatCompactIDR(disciplineSummary.total_nominal_invested)"></p>
                    </div>
                    <div class="wealth-subpanel p-3">
                        <p class="text-xs text-slate-500">Setor Tenang</p>
                        <p class="text-base font-bold text-slate-900" x-text="`${disciplineSummary.emotion_counts?.Tenang ?? 0}x`"></p>
                    </div>
                </div>

                <div class="wealth-subpanel p-3.5 space-y-2" x-show="emotionalAuditStats.total > 0">
                    <div class="flex items-center justify-between text-xs font-semibold text-slate-700">
                        <span>Audit Emosi Setoran</span>
                        <span class="num-tabular text-[#059669]" x-text="`${emotionalAuditStats.tenangPct}% Tenang`"></span>
                    </div>
                    <div class="flex h-3 w-full overflow-hidden rounded border border-slate-200">
                        <div class="bg-[#059669]" :style="`width: ${emotionalAuditStats.tenangPct}%`" title="Tenang"></div>
                        <div class="bg-[#D97706]" :style="`width: ${emotionalAuditStats.cemasPct}%`" title="Cemas"></div>
                        <div class="bg-slate-400" :style="`width: ${emotionalAuditStats.serakahPct}%`" title="Serakah"></div>
                        <div class="bg-[#DC2626]" :style="`width: ${emotionalAuditStats.fomoPct}%`" title="FOMO"></div>
                    </div>
                    <div class="flex flex-wrap gap-3 text-[11px] text-slate-600 num-tabular">
                        <span class="inline-flex items-center gap-1"><span class="h-2 w-2 rounded-sm bg-[#059669]"></span>Tenang (<span x-text="emotionalAuditStats.counts.Tenang"></span>)</span>
                        <span class="inline-flex items-center gap-1"><span class="h-2 w-2 rounded-sm bg-[#D97706]"></span>Cemas (<span x-text="emotionalAuditStats.counts.Cemas"></span>)</span>
                        <span class="inline-flex items-center gap-1"><span class="h-2 w-2 rounded-sm bg-slate-400"></span>Serakah (<span x-text="emotionalAuditStats.counts.Serakah"></span>)</span>
                        <span class="inline-flex items-center gap-1"><span class="h-2 w-2 rounded-sm bg-[#DC2626]"></span>FOMO (<span x-text="emotionalAuditStats.counts.FOMO"></span>)</span>
                    </div>
                </div>

                <div class="wealth-subpanel p-4 space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Tanggal Setor</label>
                            <input type="date" x-model="newLog.log_date" class="wealth-input text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Nominal (Rp)</label>
                            <input type="number" min="10000" step="50000" x-model.number="newLog.nominal_invested" class="wealth-input num-tabular text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Keranjang Aset</label>
                            <select x-model="newLog.target_asset_class" class="wealth-input text-sm">
                                <option value="RDPU">RDPU (Dana Darurat)</option>
                                <option value="SBN">SBN Ritel</option>
                                <option value="GOLD">Emas Batangan</option>
                                <option value="INDEX_STOCK">Indeks / Saham Sehat</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Perasaan Saat Menyetor</label>
                            <select x-model="newLog.emotional_state" class="wealth-input text-sm">
                                <option value="Tenang">Tenang</option>
                                <option value="Cemas">Cemas</option>
                                <option value="Serakah">Serakah</option>
                                <option value="FOMO">FOMO</option>
                            </select>
                        </div>
                    </div>
                    <input type="text" x-model="newLog.reflection_note" maxlength="255" placeholder="Catatan singkat (opsional)..." class="wealth-input text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                            <input type="checkbox" x-model="newLog.disciplined_status" class="h-4 w-4 rounded border-slate-300 text-[#0F3D3E] focus:ring-[#0F3D3E]">
                            Sesuai rencana awal
                        </label>
                        <button type="button" @click="addDisciplineLog()" :disabled="savingLog" class="wealth-btn-primary">Catat Setoran</button>
                    </div>
                </div>

                <div class="max-h-60 overflow-y-auto space-y-2 pr-1">
                    <template x-for="item in disciplineLogs" :key="item.id">
                        <div class="rounded-lg border border-slate-200 bg-white p-3 flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-medium text-slate-500 num-tabular">
                                    <span x-text="item.log_date_formatted"></span> &bull;
                                    <span x-text="item.target_asset_class"></span> &bull;
                                    <span x-text="item.emotional_state"></span> &bull;
                                    <span :class="item.disciplined_status ? 'text-[#059669] font-semibold' : 'text-[#DC2626] font-semibold'" x-text="item.disciplined_status ? 'Disiplin' : 'Menyimpang'"></span>
                                </p>
                                <p class="mt-1 num-tabular text-sm font-bold text-slate-900" x-text="formatIDR(item.nominal_invested)"></p>
                                <p x-show="item.reflection_note" class="mt-0.5 text-xs text-slate-600" x-text="item.reflection_note"></p>
                            </div>
                            <button type="button" @click="deleteDisciplineLog(item.id)" class="text-xs font-semibold text-[#DC2626] hover:underline shrink-0">Hapus</button>
                        </div>
                    </template>
                </div>
            @else
                <div class="wealth-subpanel p-6 text-center space-y-4">
                    <p class="text-base font-medium text-slate-900">Masuk untuk Mencatat Kebiasaan Menabung Bulanan</p>
                    <p class="text-sm text-slate-600 leading-relaxed">Lacak riwayat setoran rutinmu, pantau kondisi emosional (Tenang, Cemas, Serakah, FOMO), dan simpan Peta Finansial secara permanen.</p>
                    <div class="flex justify-center gap-3">
                        <a href="{{ route('login') }}" class="wealth-btn-primary">Masuk / Akun Demo</a>
                        <a href="{{ route('register') }}" class="wealth-btn-secondary">Daftar Gratis</a>
                    </div>
                </div>
            @endauth
        </div>
    </div>

    <div class="wealth-panel p-6 space-y-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E]">Langkah Praktis Setelah Mencetak Peta Finansial</p>
            <h3 class="mt-1 font-serif text-xl font-semibold text-slate-900">3 Cara Aman Memulai di Jalur Resmi Berizin OJK</h3>
            <p class="mt-1 text-sm text-slate-600">Platform ini tidak mempromosikan aplikasi atau kode saham tertentu. Gunakan panduan netral berikut untuk memulai dengan aman:</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-slate-700">
            <div class="wealth-subpanel p-4 space-y-1">
                <p class="font-semibold text-slate-900">1. Cek Legalitas OJK</p>
                <p class="leading-relaxed">Pastikan aplikasi reksa dana (APERD) atau sekuritas saham yang kamu pilih terdaftar dan diawasi oleh OJK, bukan grup pesan instan.</p>
            </div>
            <div class="wealth-subpanel p-4 space-y-1">
                <p class="font-semibold text-slate-900">2. Pisahkan Dana Darurat &amp; SBN</p>
                <p class="leading-relaxed">Tempatkan dana darurat di Reksa Dana Pasar Uang (RDPU), dan beli SBN Ritel hanya melalui mitra distribusi resmi Kementerian Keuangan RI.</p>
            </div>
            <div class="wealth-subpanel p-4 space-y-1">
                <p class="font-semibold text-slate-900">3. Jalankan Otomatis Saat Gajian</p>
                <p class="leading-relaxed">Sisihkan porsi investasi di awal bulan sesuai Blueprint A4 milikmu, lalu catat di Pelacak Kebiasaan agar terhindar dari transaksi emosional.</p>
            </div>
        </div>
    </div>
</section>

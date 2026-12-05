<section id="komitmen" class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="font-sans text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">Komitmen, Kebiasaan &amp; Cetak Blueprint</h2>
            <p class="mt-1 text-sm text-slate-600">Simpan rencanamu, catat setoran bulanan, atau cetak Peta Finansial 1-halaman A4.</p>
        </div>

        <div class="inline-flex flex-wrap rounded-xl border border-slate-200 bg-white p-1 gap-1">
            <button type="button" @click="komitmenTab = 'kontrak'" class="h-10 rounded-lg px-3.5 text-xs sm:text-sm font-semibold transition" :class="komitmenTab === 'kontrak' ? 'bg-[#0F3D3E] text-white' : 'text-slate-600 hover:bg-slate-50'">Cetak &amp; Tanda Tangan</button>
            <button type="button" @click="komitmenTab = 'habit'" class="h-10 rounded-lg px-3.5 text-xs sm:text-sm font-semibold transition" :class="komitmenTab === 'habit' ? 'bg-[#0F3D3E] text-white' : 'text-slate-600 hover:bg-slate-50'">Habit Tracker</button>
            <button type="button" @click="komitmenTab = 'kuis'" class="h-10 rounded-lg px-3.5 text-xs sm:text-sm font-semibold transition" :class="komitmenTab === 'kuis' ? 'bg-[#0F3D3E] text-white' : 'text-slate-600 hover:bg-slate-50'">Kuis Pre/Post</button>
            <button type="button" @click="komitmenTab = 'buku'" class="h-10 rounded-lg px-3.5 text-xs sm:text-sm font-semibold transition" :class="komitmenTab === 'buku' ? 'bg-[#0F3D3E] text-white' : 'text-slate-600 hover:bg-slate-50'">3 Buku Klasik</button>
        </div>
    </div>

    <div x-show="komitmenTab === 'kontrak'" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 wealth-panel p-6 space-y-4">
            <h3 class="text-lg font-bold text-slate-900">Komitmen Anti-Panik &amp; Ekspor A4</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="bp-label" class="block text-xs font-medium text-slate-600 mb-1">Judul Peta Finansial</label>
                    <input id="bp-label" type="text" x-model="blueprintLabel" maxlength="100" class="wealth-input">
                </div>
                <div>
                    <label for="bp-signer" class="block text-xs font-medium text-slate-600 mb-1">Nama Lengkapmu</label>
                    <input id="bp-signer" type="text" x-model="contractSignerName" maxlength="120" class="wealth-input" placeholder="Ketik nama lengkap">
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <span class="text-xs font-medium text-slate-600">Tanda Tangan Digital</span>
                    <button type="button" @click="clearSignatureCanvas()" class="text-xs font-semibold text-[#DC2626] hover:underline">Bersihkan</button>
                </div>
                <canvas x-ref="signaturePad" width="460" height="110" class="w-full h-28 rounded-xl border border-dashed border-slate-300 bg-[#F8FAFC] cursor-crosshair touch-none"></canvas>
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
                <a :href="guestPrintUrl" target="_blank" rel="noopener" class="wealth-btn-secondary">Cetak Peta A4</a>
            </div>

            @auth
                <div class="border-t border-slate-200 pt-3 space-y-2" x-show="savedBlueprints.length > 0">
                    <p class="text-xs font-semibold uppercase text-slate-500">Blueprint Tersimpan</p>
                    <template x-for="bp in savedBlueprints" :key="bp.id">
                        <div class="wealth-subpanel p-3 flex items-center justify-between gap-2 text-xs">
                            <div>
                                <p class="font-semibold text-slate-900" x-text="bp.blueprint_label"></p>
                                <p class="text-slate-600 num-tabular" x-text="`Usia ${bp.profile_age} • ${formatCompactIDR(bp.monthly_budget)}/bln`"></p>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <a :href="bp.print_url" target="_blank" rel="noopener" class="font-semibold text-[#0F3D3E] hover:underline">Cetak A4</a>
                                <button type="button" @click="deleteBlueprint(bp.id)" class="font-semibold text-[#DC2626] hover:underline">Hapus</button>
                            </div>
                        </div>
                    </template>
                </div>
            @endauth
        </div>

        <div class="lg:col-span-5 wealth-panel p-6 space-y-3">
            <h3 class="text-lg font-bold text-slate-900">3 Cara Aman Memulai</h3>
            <div class="wealth-subpanel p-3.5 text-sm text-slate-700"><strong>1. Cek Izin OJK:</strong> Pilih aplikasi reksa dana (APERD) atau sekuritas resmi terdaftar OJK.</div>
            <div class="wealth-subpanel p-3.5 text-sm text-slate-700"><strong>2. Pisahkan Pos:</strong> Taruh dana darurat di RDPU dan beli SBN Ritel lewat mitra resmi Kemenkeu.</div>
            <div class="wealth-subpanel p-3.5 text-sm text-slate-700"><strong>3. Rutin Awal Bulan:</strong> Setor konsisten setiap gajian tanpa tergoda rumor harian.</div>
        </div>
    </div>

    <div x-show="komitmenTab === 'habit'" class="wealth-panel p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-900">Pelacak Kebiasaan &amp; Audit Emosi</h3>
            <span class="num-tabular text-base font-bold text-[#059669]" x-text="`${disciplineSummary.current_streak} Bln Konsisten`"></span>
        </div>

        @auth
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-6 space-y-3.5">
                    <div class="grid grid-cols-3 gap-2.5 text-center num-tabular text-xs">
                        <div class="wealth-subpanel p-3">
                            <p class="text-slate-500">Kepatuhan</p>
                            <p class="text-base font-bold text-[#059669]" x-text="`${disciplineSummary.compliance_rate_pct}%`"></p>
                        </div>
                        <div class="wealth-subpanel p-3">
                            <p class="text-slate-500">Total Setor</p>
                            <p class="text-base font-bold text-slate-900" x-text="formatCompactIDR(disciplineSummary.total_nominal_invested)"></p>
                        </div>
                        <div class="wealth-subpanel p-3">
                            <p class="text-slate-500">Setor Tenang</p>
                            <p class="text-base font-bold text-slate-900" x-text="`${disciplineSummary.emotion_counts?.Tenang ?? 0}x`"></p>
                        </div>
                    </div>

                    <div class="wealth-subpanel p-3.5 space-y-1.5" x-show="emotionalAuditStats.total > 0">
                        <div class="flex justify-between text-xs font-semibold text-slate-700">
                            <span>Audit Emosi Setoran</span>
                            <span class="num-tabular text-[#059669]" x-text="`${emotionalAuditStats.tenangPct}% Tenang`"></span>
                        </div>
                        <div class="flex h-3 w-full overflow-hidden rounded border border-slate-200">
                            <div class="bg-[#059669]" :style="`width: ${emotionalAuditStats.tenangPct}%`"></div>
                            <div class="bg-[#D97706]" :style="`width: ${emotionalAuditStats.cemasPct}%`"></div>
                            <div class="bg-slate-400" :style="`width: ${emotionalAuditStats.serakahPct}%`"></div>
                            <div class="bg-[#DC2626]" :style="`width: ${emotionalAuditStats.fomoPct}%`"></div>
                        </div>
                    </div>

                    <div class="wealth-subpanel p-4 space-y-2.5">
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
                                Sesuai rencana awal
                            </label>
                            <button type="button" @click="addDisciplineLog()" :disabled="savingLog" class="wealth-btn-primary h-10 text-xs">Catat Setoran</button>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 max-h-80 overflow-y-auto space-y-2 pr-1">
                    <template x-for="item in disciplineLogs" :key="item.id">
                        <div class="rounded-xl border border-slate-200 bg-white p-3 flex items-center justify-between gap-2 text-xs">
                            <div>
                                <p class="text-slate-500 num-tabular"><span x-text="item.log_date_formatted"></span> &bull; <span x-text="item.target_asset_class"></span> &bull; <span x-text="item.emotional_state"></span></p>
                                <p class="font-bold text-slate-900 num-tabular" x-text="formatIDR(item.nominal_invested)"></p>
                            </div>
                            <button type="button" @click="deleteDisciplineLog(item.id)" class="font-semibold text-[#DC2626] hover:underline">Hapus</button>
                        </div>
                    </template>
                </div>
            </div>
        @else
            <div class="wealth-subpanel p-6 text-center space-y-3">
                <p class="text-sm font-medium text-slate-900">Masuk untuk Mencatat Kebiasaan Menabung Bulanan</p>
                <div class="flex justify-center gap-2.5">
                    <a href="{{ route('login') }}" class="wealth-btn-primary">Masuk / Demo</a>
                    <a href="{{ route('register') }}" class="wealth-btn-secondary">Daftar</a>
                </div>
            </div>
        @endauth
    </div>

    <div x-show="komitmenTab === 'kuis'" class="wealth-panel p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200 pb-3">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Uji Pemahaman: Pre-Test vs. Post-Test</h3>
                <p class="text-xs text-slate-500">5 skenario berbeda untuk mengukur penurunan bias FOMO secara objektif.</p>
            </div>
            <div class="inline-flex rounded-xl border border-slate-200 bg-slate-100 p-1">
                <button type="button" @click="quizActiveTab = 'pre'" class="h-9 rounded-lg px-3 text-xs font-semibold transition" :class="quizActiveTab === 'pre' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600'">Pre-Test</button>
                <button type="button" @click="quizActiveTab = 'post'" class="h-9 rounded-lg px-3 text-xs font-semibold transition" :class="quizActiveTab === 'post' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600'">Post-Test</button>
            </div>
        </div>

        <template x-if="literacyDelta">
            <div class="rounded-xl border border-emerald-200 bg-[#ecfdf5] p-3 flex flex-wrap items-center justify-between gap-3 text-sm num-tabular">
                <span class="font-semibold text-[#065f46]">Skor: <strong x-text="`${preTestResult.score_correct}/5 → ${postTestResult.score_correct}/5`"></strong></span>
                <span class="font-semibold text-[#059669]" x-text="`Penurunan Bias FOMO: ${literacyDelta.fomoReduction >= 0 ? `-${literacyDelta.fomoReduction}%` : `+${Math.abs(literacyDelta.fomoReduction)}%`}`"></span>
            </div>
        </template>

        <div x-show="quizActiveTab === 'pre'" class="space-y-3">
            <template x-for="(q, idx) in preQuizQuestions" :key="`pre_${q.id}`">
                <div class="wealth-subpanel p-4">
                    <p class="text-sm font-medium text-slate-900"><span class="num-tabular font-bold text-[#0F3D3E] mr-1" x-text="`0${idx + 1}.`"></span><span x-text="q.prompt"></span></p>
                    <div class="mt-2.5 grid grid-cols-1 md:grid-cols-2 gap-2">
                        <template x-for="(optText, optKey) in q.options" :key="`pre_${q.id}_${optKey}`">
                            <label class="flex items-start gap-2 rounded-xl border p-2.5 text-xs sm:text-sm cursor-pointer transition"
                                   :class="preAnswers[q.id] === optKey ? 'border-[#0F3D3E] bg-white font-medium text-slate-900 ring-1 ring-[#0F3D3E]' : 'border-slate-200 bg-white text-slate-700'">
                                <input type="radio" :name="`pre_${q.id}`" :value="optKey" x-model="preAnswers[q.id]" class="mt-0.5 text-[#0F3D3E] focus:ring-[#0F3D3E]">
                                <span><strong class="uppercase mr-1" x-text="`${optKey}.`"></strong><span x-text="optText"></span></span>
                            </label>
                        </template>
                    </div>
                    <template x-if="getQuestionBreakdown(preTestResult, q.id)">
                        <div class="mt-2 rounded-lg border p-2.5 text-xs"
                             :class="getQuestionBreakdown(preTestResult, q.id).is_correct ? 'border-emerald-200 bg-[#ecfdf5] text-[#065f46]' : 'border-red-200 bg-red-50 text-red-900'">
                            <span class="font-semibold" x-text="getQuestionBreakdown(preTestResult, q.id).is_correct ? 'Tepat. ' : `Kurang tepat (benar: ${getQuestionBreakdown(preTestResult, q.id).correct.toUpperCase()}). `"></span>
                            <span class="text-slate-700" x-text="getQuestionBreakdown(preTestResult, q.id).explanation"></span>
                        </div>
                    </template>
                </div>
            </template>
            <button type="button" @click="submitQuiz('PRE_TEST')" :disabled="quizSubmitting" class="wealth-btn-primary">Simpan Pre-Test</button>
        </div>

        <div x-show="quizActiveTab === 'post'" class="space-y-3">
            <template x-for="(q, idx) in postQuizQuestions" :key="`post_${q.id}`">
                <div class="wealth-subpanel p-4">
                    <p class="text-sm font-medium text-slate-900"><span class="num-tabular font-bold text-[#0F3D3E] mr-1" x-text="`0${idx + 1}.`"></span><span x-text="q.prompt"></span></p>
                    <div class="mt-2.5 grid grid-cols-1 md:grid-cols-2 gap-2">
                        <template x-for="(optText, optKey) in q.options" :key="`post_${q.id}_${optKey}`">
                            <label class="flex items-start gap-2 rounded-xl border p-2.5 text-xs sm:text-sm cursor-pointer transition"
                                   :class="postAnswers[q.id] === optKey ? 'border-[#0F3D3E] bg-white font-medium text-slate-900 ring-1 ring-[#0F3D3E]' : 'border-slate-200 bg-white text-slate-700'">
                                <input type="radio" :name="`post_${q.id}`" :value="optKey" x-model="postAnswers[q.id]" class="mt-0.5 text-[#0F3D3E] focus:ring-[#0F3D3E]">
                                <span><strong class="uppercase mr-1" x-text="`${optKey}.`"></strong><span x-text="optText"></span></span>
                            </label>
                        </template>
                    </div>
                    <template x-if="getQuestionBreakdown(postTestResult, q.id)">
                        <div class="mt-2 rounded-lg border p-2.5 text-xs"
                             :class="getQuestionBreakdown(postTestResult, q.id).is_correct ? 'border-emerald-200 bg-[#ecfdf5] text-[#065f46]' : 'border-red-200 bg-red-50 text-red-900'">
                            <span class="font-semibold" x-text="getQuestionBreakdown(postTestResult, q.id).is_correct ? 'Tepat. ' : `Kurang tepat (benar: ${getQuestionBreakdown(postTestResult, q.id).correct.toUpperCase()}). `"></span>
                            <span class="text-slate-700" x-text="getQuestionBreakdown(postTestResult, q.id).explanation"></span>
                        </div>
                    </template>
                </div>
            </template>
            <button type="button" @click="submitQuiz('POST_TEST')" :disabled="quizSubmitting" class="wealth-btn-primary">Simpan Post-Test</button>
        </div>
    </div>

    <div x-show="komitmenTab === 'buku'" class="wealth-panel p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200 pb-3">
            <h3 class="text-lg font-bold text-slate-900">Intisari 3 Buku Klasik Investasi</h3>
            <div class="flex flex-wrap gap-1.5">
                <button type="button" @click="activeBookTab = 'graham'" class="h-9 rounded-lg px-3 text-xs font-semibold transition" :class="activeBookTab === 'graham' ? 'bg-[#0F3D3E] text-white' : 'bg-slate-100 text-slate-700'">Intelligent Investor</button>
                <button type="button" @click="activeBookTab = 'buffett'" class="h-9 rounded-lg px-3 text-xs font-semibold transition" :class="activeBookTab === 'buffett' ? 'bg-[#0F3D3E] text-white' : 'bg-slate-100 text-slate-700'">Warren Buffett</button>
                <button type="button" @click="activeBookTab = 'housel'" class="h-9 rounded-lg px-3 text-xs font-semibold transition" :class="activeBookTab === 'housel' ? 'bg-[#0F3D3E] text-white' : 'bg-slate-100 text-slate-700'">Psychology of Money</button>
            </div>
        </div>

        <div x-show="activeBookTab === 'graham'" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-6 space-y-2 text-sm text-slate-700">
                <p class="font-bold text-slate-900">Benjamin Graham &bull; Mr. Market &amp; Margin of Safety</p>
                <p>Harga harian pasar adalah emosi sesaat. Beli bisnis sehat ketika pasar panik memberi diskon besar dari nilai aslinya.</p>
            </div>
            <div class="lg:col-span-6 wealth-subpanel p-4 space-y-2">
                <div class="flex justify-between text-xs font-medium">
                    <span>Simulasi Emosi Pasar</span>
                    <span class="num-tabular font-bold" x-text="`Skor ${mrMarketMood}`"></span>
                </div>
                <input type="range" min="-50" max="50" step="5" x-model.number="mrMarketMood" class="range-slider">
                <div class="rounded-lg border p-2.5 text-xs"
                     :class="mrMarketAdvice.tone === 'safe' ? 'border-emerald-200 bg-[#ecfdf5] text-[#065f46]' : (mrMarketAdvice.tone === 'danger' ? 'border-red-200 bg-red-50 text-red-900' : 'border-amber-200 bg-amber-50 text-amber-900')">
                    <p class="font-semibold" x-text="mrMarketAdvice.badge"></p>
                    <p class="mt-0.5 text-slate-700" x-text="mrMarketAdvice.advice"></p>
                </div>
            </div>
        </div>

        <div x-show="activeBookTab === 'buffett'" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div class="wealth-subpanel p-4"><p class="font-semibold text-slate-900">Lingkar Kompetensi</p><p class="mt-1 text-xs text-slate-600">Investasikan modal hanya pada bisnis yang cara kerjanya benar-benar kamu pahami.</p></div>
            <div class="wealth-subpanel p-4"><p class="font-semibold text-slate-900">Economic Moat</p><p class="mt-1 text-xs text-slate-600">Pilih bisnis dengan keunggulan kompetitif yang sulit ditiru pesaing puluhan tahun.</p></div>
        </div>

        <div x-show="activeBookTab === 'housel'" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div class="wealth-subpanel p-4"><p class="font-semibold text-slate-900">Rasa Cukup ("Enough")</p><p class="mt-1 text-xs text-slate-600">Jangan mempertaruhkan keamanan keluarga demi mengejar untung cepat yang tidak perlu.</p></div>
            <div class="wealth-subpanel p-4"><p class="font-semibold text-slate-900">Daya Tahan Psikologis</p><p class="mt-1 text-xs text-slate-600">Bantalan kas membuatmu tetap tenang dan tidak terpaksa menjual aset saat pasar badai.</p></div>
        </div>
    </div>

    <div class="flex justify-start">
        <button type="button" @click="setModule('krisis')" class="wealth-btn-secondary">&larr; Kembali ke Uji Krisis</button>
    </div>
</section>

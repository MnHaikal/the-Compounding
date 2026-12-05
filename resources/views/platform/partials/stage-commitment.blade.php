<div class="space-y-6">
    <div class="panel-card p-6 sm:p-7">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-ink-200 pb-4 mb-5">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-brand-700">Kurasi Prinsip Investasi Klasik</p>
                <h2 class="mt-1 text-xl font-extrabold tracking-tight text-ink-950">Pustaka Kebijaksanaan Kontekstual Pasar Modal Indonesia</h2>
                <p class="mt-0.5 text-xs text-ink-600">Prinsip abadi dari Benjamin Graham, Warren Buffett, dan Morgan Housel yang diadaptasi untuk investor BEI.</p>
            </div>
            <div class="flex flex-wrap gap-1.5">
                <button type="button" @click="activeBookTab = 'graham'" class="rounded-xl px-3.5 py-2 text-xs font-semibold transition" :class="activeBookTab === 'graham' ? 'bg-ink-950 text-white' : 'bg-ink-100 text-ink-700 hover:bg-ink-200'">The Intelligent Investor</button>
                <button type="button" @click="activeBookTab = 'buffett'" class="rounded-xl px-3.5 py-2 text-xs font-semibold transition" :class="activeBookTab === 'buffett' ? 'bg-ink-950 text-white' : 'bg-ink-100 text-ink-700 hover:bg-ink-200'">Essays of Warren Buffett</button>
                <button type="button" @click="activeBookTab = 'housel'" class="rounded-xl px-3.5 py-2 text-xs font-semibold transition" :class="activeBookTab === 'housel' ? 'bg-ink-950 text-white' : 'bg-ink-100 text-ink-700 hover:bg-ink-200'">Psychology of Money</button>
            </div>
        </div>

        <div x-show="activeBookTab === 'graham'" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-6 space-y-3">
                <p class="text-[11px] font-bold uppercase tracking-wider text-brand-700">Benjamin Graham &bull; Prinsip Nilai Intrinsik</p>
                <h3 class="text-lg font-extrabold text-ink-950">Konsep Mr. Market &amp; Margin of Safety</h3>
                <ul class="space-y-2 text-xs text-ink-700">
                    <li class="rounded-xl bg-ink-50/70 p-3.5 border border-ink-200"><strong>1. Mr. Market adalah Pelayan, Bukan Penasihat:</strong> Fluktuasi harga harian sering mencerminkan emosi pasar sesaat, bukan nilai fundamental perusahaan.</li>
                    <li class="rounded-xl bg-ink-50/70 p-3.5 border border-ink-200"><strong>2. Margin of Safety (MoS):</strong> Membeli pada harga terdiskon dari nilai wajar melindungi modal ketika asumsi bisnis menghadapi tekanan makro.</li>
                    <li class="rounded-xl bg-ink-50/70 p-3.5 border border-ink-200"><strong>3. Disiplin Analisis vs. Spekulasi:</strong> Keputusan investasi yang sehat selalu bertumpu pada arus kas dan keamanan pokok modal.</li>
                </ul>
            </div>
            <div class="lg:col-span-6 rounded-xl border border-ink-200 bg-ink-50/70 p-5 space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-xs font-bold text-ink-800">Kalibrator Emosi Mr. Market</span>
                    <span class="tabular-nums-mono text-xs font-bold text-ink-950" x-text="`Indeks Sentimen: ${mrMarketMood}`"></span>
                </div>
                <input type="range" min="-50" max="50" step="5" x-model.number="mrMarketMood" class="range-slider">
                <div class="flex justify-between text-[11px] text-ink-500">
                    <span>-50 (Panik Krisis)</span>
                    <span>0 (Netral)</span>
                    <span>+50 (Euforia Pasar)</span>
                </div>
                <div class="rounded-xl p-3.5 border"
                     :class="mrMarketAdvice.tone === 'safe' ? 'bg-emerald-50 border-emerald-200 text-emerald-950' : (mrMarketAdvice.tone === 'danger' ? 'bg-rose-50 border-rose-200 text-rose-950' : 'bg-amber-50 border-amber-200 text-amber-950')">
                    <p class="text-xs font-extrabold" x-text="mrMarketAdvice.badge"></p>
                    <p class="mt-1 text-xs leading-relaxed" x-text="mrMarketAdvice.advice"></p>
                </div>
            </div>
        </div>

        <div x-show="activeBookTab === 'buffett'" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="rounded-xl border border-ink-200 bg-ink-50/70 p-4">
                <p class="text-xs font-extrabold text-brand-800">Circle of Competence</p>
                <p class="mt-1.5 text-xs text-ink-700 leading-relaxed">Hanya alokasikan modal pada model bisnis yang Anda pahami sumber pendapatan dan risikonya. Batasi eksposur di luar lingkar pemahaman Anda.</p>
            </div>
            <div class="rounded-xl border border-ink-200 bg-ink-50/70 p-4">
                <p class="text-xs font-extrabold text-brand-800">Economic Moat Berkelanjutan</p>
                <p class="mt-1.5 text-xs text-ink-700 leading-relaxed">Utamakan perusahaan dengan keunggulan kompetitif jangka panjang seperti efisiensi biaya, jaringan distribusi, dan loyalitas pelanggan yang melindungi margin laba.</p>
            </div>
            <div class="rounded-xl border border-ink-200 bg-ink-50/70 p-4">
                <p class="text-xs font-extrabold text-brand-800">Minimalkan Gesekan Transaksi</p>
                <p class="mt-1.5 text-xs text-ink-700 leading-relaxed">Keunggulan investor jangka panjang datang dari kesabaran membiarkan aset berkualitas bekerja tanpa terganggu oleh aktivitas beli-jual harian.</p>
            </div>
        </div>

        <div x-show="activeBookTab === 'housel'" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="rounded-xl border border-ink-200 bg-ink-50/70 p-4">
                <p class="text-xs font-extrabold text-ink-950">Mengelola Rasa Cukup</p>
                <p class="mt-1.5 text-xs text-ink-700 leading-relaxed">Menghindari target imbal hasil tidak masuk akal menjaga Anda dari mempertaruhkan keamanan finansial keluarga demi mengejar pengakuan jangka pendek.</p>
            </div>
            <div class="rounded-xl border border-ink-200 bg-ink-50/70 p-4">
                <p class="text-xs font-extrabold text-ink-950">Keberuntungan vs. Risiko</p>
                <p class="mt-1.5 text-xs text-ink-700 leading-relaxed">Bedakan antara hasil berisiko yang kebetulan berhasil sesaat dengan strategi alokasi aset yang konsisten bertahan di berbagai siklus ekonomi.</p>
            </div>
            <div class="rounded-xl border border-ink-200 bg-ink-50/70 p-4">
                <p class="text-xs font-extrabold text-ink-950">Daya Tahan Psikologis</p>
                <p class="mt-1.5 text-xs text-ink-700 leading-relaxed">Ketahanan finansial jangka panjang dibangun lewat penyangga likuiditas (RDPU dan SBN Ritel) agar Anda tidak terpaksa menjual saham di saat krisis.</p>
            </div>
        </div>
    </div>

    <div class="panel-card p-6 sm:p-7 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-ink-200 pb-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-brand-700">Evaluasi Dampak Pemahaman</p>
                <h2 class="mt-1 text-xl font-extrabold tracking-tight text-ink-950">Asesmen Akhir &amp; Komparasi Penurunan Bias FOMO</h2>
                <p class="mt-0.5 text-xs text-ink-600">Uji kembali pemahaman Anda setelah menyelesaikan simulasi untuk melihat perubahan skor logika compounding.</p>
            </div>

            <template x-if="literacyDelta">
                <div class="flex flex-wrap items-center gap-4 rounded-xl bg-ink-950 text-white px-4 py-3">
                    <div>
                        <p class="text-[10px] uppercase tracking-wider text-ink-400 font-semibold">Perubahan Skor</p>
                        <p class="tabular-nums-mono text-sm font-extrabold" x-text="`${preTestResult.score_correct}/5 -> ${postTestResult.score_correct}/5`"></p>
                    </div>
                    <div class="border-l border-white/15 pl-4">
                        <p class="text-[10px] uppercase tracking-wider text-ink-400 font-semibold">Penurunan Bias FOMO</p>
                        <p class="tabular-nums-mono text-sm font-extrabold text-brand-400" x-text="literacyDelta.fomoReduction >= 0 ? `-${literacyDelta.fomoReduction}%` : `+${Math.abs(literacyDelta.fomoReduction)}%`"></p>
                    </div>
                </div>
            </template>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <template x-for="(q, idx) in quizQuestions" :key="`post_${q.id}`">
                <div class="rounded-xl border border-ink-200 bg-ink-50/40 p-4">
                    <p class="text-xs font-bold text-ink-900 leading-snug">
                        <span class="tabular-nums-mono text-brand-700 mr-1" x-text="`0${idx + 1}.`"></span>
                        <span x-text="q.prompt"></span>
                    </p>
                    <div class="mt-2.5 space-y-1.5">
                        <template x-for="(optText, optKey) in q.options" :key="`post_${q.id}_${optKey}`">
                            <label class="flex items-start gap-2 rounded-lg border p-2.5 text-[11px] cursor-pointer transition"
                                   :class="postAnswers[q.id] === optKey ? 'border-brand-700 bg-brand-50/70 font-semibold text-ink-950' : 'border-ink-200 bg-white text-ink-700'">
                                <input type="radio" :name="`post_${q.id}`" :value="optKey" x-model="postAnswers[q.id]" class="mt-0.5 text-brand-700 focus:ring-brand-600">
                                <span><strong class="uppercase mr-1" x-text="`${optKey}.`"></strong><span x-text="optText"></span></span>
                            </label>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <button type="button" @click="submitQuiz('POST_TEST')" :disabled="quizSubmitting" class="rounded-xl bg-brand-700 px-5 py-2.5 text-xs sm:text-sm font-semibold text-white shadow-sm hover:bg-brand-800 transition">
                Simpan &amp; Evaluasi Skor Akhir
            </button>
            <template x-if="postTestResult">
                <div class="text-xs font-semibold text-emerald-950 bg-emerald-50 border border-emerald-200 px-3.5 py-2 rounded-xl"
                     x-text="`Skor Akhir: ${postTestResult.score_correct}/5 Benar | Logika Compounding ${postTestResult.compounding_logic_score}% | Bias FOMO ${postTestResult.fomo_bias_score}%`"></div>
            </template>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-6 panel-card p-6 space-y-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-brand-700">Komitmen Tertulis &amp; Ekspor Dokumen</p>
                <h3 class="mt-1 text-lg font-extrabold tracking-tight text-ink-950">Behavioral Self-Contract &amp; Cetak Blueprint A4</h3>
            </div>
            <p class="text-xs text-ink-600 leading-relaxed">
                Saya berkomitmen menjalankan investasi berkala sesuai alokasi profil risiko pribadi, menghindari saham spekulatif tanpa arus kas jelas, dan <strong>tidak menjual aset produktif karena kepanikan pasar</strong>.
            </p>

            <div>
                <label class="block text-xs font-bold text-ink-800 mb-1">Judul Blueprint</label>
                <input type="text" x-model="blueprintLabel" maxlength="100" class="input-field">
            </div>

            <div>
                <label class="block text-xs font-bold text-ink-800 mb-1">Nama Lengkap Penanda Tangan</label>
                <input type="text" x-model="contractSignerName" maxlength="120" class="input-field" placeholder="Nama lengkap Anda">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <span class="text-xs font-bold text-ink-800">Tanda Tangan Digital</span>
                    <button type="button" @click="clearSignatureCanvas()" class="text-[11px] font-semibold text-rose-700 hover:underline">Hapus Goresan</button>
                </div>
                <canvas x-ref="signaturePad" width="460" height="120" class="w-full h-28 rounded-xl border border-dashed border-ink-300 bg-ink-50/70 cursor-crosshair touch-none"></canvas>
            </div>

            <div class="flex flex-wrap gap-2.5 pt-1">
                <button type="button" @click="signBehavioralContract()" class="rounded-xl bg-ink-950 px-4 py-2.5 text-xs font-semibold text-white hover:bg-ink-800 transition">
                    <span x-text="contractSigned ? 'Kontrak Disahkan' : 'Sahkan Kontrak Perilaku'"></span>
                </button>

                @auth
                    <button type="button" @click="saveBlueprintToServer()" :disabled="savingBlueprint" class="rounded-xl bg-brand-700 px-4 py-2.5 text-xs font-semibold text-white hover:bg-brand-800 transition">
                        <span x-show="!savingBlueprint">Simpan Blueprint ke Akun</span>
                        <span x-show="savingBlueprint">Menyimpan...</span>
                    </button>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl bg-brand-700 px-4 py-2.5 text-xs font-semibold text-white hover:bg-brand-800 transition">
                        Masuk untuk Simpan Permanen
                    </a>
                @endauth

                <a :href="guestPrintUrl" target="_blank" rel="noopener" class="rounded-xl border border-ink-300 bg-white px-4 py-2.5 text-xs font-semibold text-ink-900 hover:bg-ink-100 transition">
                    Pratinjau &amp; Cetak Blueprint A4
                </a>
            </div>

            @auth
                <div class="border-t border-ink-200 pt-4 space-y-2" x-show="savedBlueprints.length > 0">
                    <p class="text-[11px] font-bold text-ink-500 uppercase tracking-wider">Blueprint Tersimpan</p>
                    <template x-for="bp in savedBlueprints" :key="bp.id">
                        <div class="rounded-xl border border-ink-200 bg-ink-50/70 p-3 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-bold text-ink-900" x-text="bp.blueprint_label"></p>
                                <p class="text-[11px] text-ink-600" x-text="`Usia ${bp.profile_age} thn (${bp.burden_label}) • ${formatCompactIDR(bp.monthly_budget)}/bln • ${bp.allocation_equity_pct}/${bp.allocation_fixed_pct}/${bp.allocation_cash_pct}%`"></p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <a :href="bp.print_url" target="_blank" rel="noopener" class="rounded-lg bg-white border border-ink-300 px-2.5 py-1 text-[11px] font-semibold text-ink-800 hover:bg-ink-100">Cetak A4</a>
                                <button type="button" @click="deleteBlueprint(bp.id)" class="text-[11px] font-semibold text-rose-700 hover:underline">Hapus</button>
                            </div>
                        </div>
                    </template>
                </div>
            @endauth
        </div>

        <div class="lg:col-span-6 panel-card p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-ink-500">Pelacak Eksekusi &amp; Emosi</p>
                    <h3 class="mt-1 text-lg font-extrabold tracking-tight text-ink-950">Consistency Habit Tracker</h3>
                </div>
                <div class="text-right">
                    <p class="text-[11px] text-ink-500">Streak Konsisten</p>
                    <p class="tabular-nums-mono text-xl font-extrabold text-brand-700" x-text="`${disciplineSummary.current_streak} Bulan`"></p>
                </div>
            </div>

            @auth
                <div class="grid grid-cols-3 gap-2.5 text-center">
                    <div class="rounded-xl bg-emerald-50/70 border border-emerald-200 p-2.5">
                        <p class="text-[10px] font-semibold text-emerald-900">Tingkat Kepatuhan</p>
                        <p class="tabular-nums-mono text-sm font-extrabold text-emerald-950" x-text="`${disciplineSummary.compliance_rate_pct}%`"></p>
                    </div>
                    <div class="rounded-xl bg-ink-50 border border-ink-200 p-2.5">
                        <p class="text-[10px] font-semibold text-ink-600">Total Terealisasi</p>
                        <p class="tabular-nums-mono text-sm font-extrabold text-ink-950" x-text="formatCompactIDR(disciplineSummary.total_nominal_invested)"></p>
                    </div>
                    <div class="rounded-xl bg-ink-50 border border-ink-200 p-2.5">
                        <p class="text-[10px] font-semibold text-ink-600">Kondisi Tenang</p>
                        <p class="tabular-nums-mono text-sm font-extrabold text-ink-950" x-text="`${disciplineSummary.emotion_counts?.Tenang ?? 0}x`"></p>
                    </div>
                </div>

                <div class="rounded-xl border border-ink-200 bg-ink-50/60 p-4 space-y-3">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-ink-700 mb-1">Tanggal Setor</label>
                            <input type="date" x-model="newLog.log_date" class="input-field text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-ink-700 mb-1">Nominal (IDR)</label>
                            <input type="number" min="10000" step="50000" x-model.number="newLog.nominal_invested" class="input-field tabular-nums-mono text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-ink-700 mb-1">Kelas Aset</label>
                            <select x-model="newLog.target_asset_class" class="input-field text-xs">
                                <option value="RDPU">RDPU (Pasar Uang)</option>
                                <option value="SBN">SBN Ritel</option>
                                <option value="GOLD">Emas Batangan</option>
                                <option value="INDEX_STOCK">Indeks / Blue Chip</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-ink-700 mb-1">Kondisi Emosi</label>
                            <select x-model="newLog.emotional_state" class="input-field text-xs">
                                <option value="Tenang">Tenang</option>
                                <option value="Cemas">Cemas</option>
                                <option value="Serakah">Serakah</option>
                                <option value="FOMO">FOMO</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <label class="inline-flex items-center gap-2 text-xs font-medium text-ink-800 cursor-pointer">
                            <input type="checkbox" x-model="newLog.disciplined_status" class="rounded border-ink-300 text-brand-700 focus:ring-brand-600">
                            Sesuai blueprint awal
                        </label>
                        <button type="button" @click="addDisciplineLog()" :disabled="savingLog" class="rounded-xl bg-ink-950 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-800 transition">
                            Catat Setoran
                        </button>
                    </div>
                    <input type="text" x-model="newLog.reflection_note" maxlength="255" placeholder="Catatan refleksi keputusan (opsional)..." class="input-field text-xs">
                </div>

                <div class="max-h-64 overflow-y-auto space-y-2 pr-1">
                    <template x-for="item in disciplineLogs" :key="item.id">
                        <div class="rounded-xl border border-ink-200 bg-white p-3 flex items-start justify-between gap-3">
                            <div>
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="tabular-nums-mono text-xs font-bold text-ink-900" x-text="item.log_date_formatted"></span>
                                    <span class="rounded bg-ink-100 px-1.5 py-0.5 text-[10px] font-semibold text-ink-700" x-text="item.target_asset_class"></span>
                                    <span class="rounded px-1.5 py-0.5 text-[10px] font-semibold"
                                          :class="item.emotional_state === 'Tenang' ? 'bg-emerald-50 text-emerald-800' : 'bg-amber-50 text-amber-800'"
                                          x-text="item.emotional_state"></span>
                                    <span class="rounded px-1.5 py-0.5 text-[10px] font-semibold"
                                          :class="item.disciplined_status ? 'bg-brand-100 text-brand-900' : 'bg-rose-100 text-rose-900'"
                                          x-text="item.disciplined_status ? 'Disiplin' : 'Menyimpang'"></span>
                                </div>
                                <p class="mt-1 tabular-nums-mono text-xs font-bold text-brand-800" x-text="formatIDR(item.nominal_invested)"></p>
                                <p x-show="item.reflection_note" class="mt-0.5 text-[11px] text-ink-600" x-text="item.reflection_note"></p>
                            </div>
                            <button type="button" @click="deleteDisciplineLog(item.id)" class="text-[11px] font-semibold text-rose-600 hover:underline shrink-0">Hapus</button>
                        </div>
                    </template>
                </div>
            @else
                <div class="rounded-xl border border-ink-200 bg-ink-50/70 p-6 text-center space-y-3">
                    <p class="text-sm font-bold text-ink-950">Masuk untuk Mengaktifkan Pelacak Kebiasaan Bulanan</p>
                    <p class="text-xs text-ink-600 leading-relaxed">Catat realisasi setoran bulanan, audit kondisi emosional (Tenang, Cemas, Serakah, FOMO), serta simpan Blueprint Anda secara permanen.</p>
                    <div class="flex justify-center gap-2 pt-1">
                        <a href="{{ route('login') }}" class="rounded-xl bg-ink-950 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-800">Masuk / Akun Demo</a>
                        <a href="{{ route('register') }}" class="rounded-xl border border-ink-300 bg-white px-4 py-2 text-xs font-semibold text-ink-800 hover:bg-ink-100">Buat Akun</a>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</div>

<section id="beranda" class="space-y-12 sm:space-y-16 pb-8">
    <div class="py-4 sm:py-8 lg:py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <div class="lg:col-span-6 space-y-6">
                <span class="inline-flex items-center gap-2 rounded-full bg-[#ECFDF5] px-4 py-1.5 text-xs font-semibold text-[#065F46]">
                    <span class="h-2 w-2 rounded-full bg-[#059669]"></span>
                    Netral &amp; Edukatif &bull; Tanpa Jualan Produk
                </span>

                <h1 class="font-sans text-4xl sm:text-5xl lg:text-[3.35rem] font-bold tracking-tight text-slate-900 leading-[1.12]">
                    Investasi Tenang untuk
                    <span class="block sm:inline text-[#059669] underline decoration-emerald-400/70 decoration-4 underline-offset-8">Semua Usia</span>
                </h1>

                <p class="text-lg text-slate-500 leading-relaxed max-w-lg">
                    Mulai muda menang waktu. Mulai usia 40+ tetap belum terlambat. Rancang peta aman dan anti-FOMO.
                </p>

                <div class="flex flex-wrap items-center gap-3.5 pt-2">
                    <button type="button" @click="setModule('profil')" class="wealth-btn-primary h-12 px-7 text-sm sm:text-base shadow-sm">
                        Rancang Peta Saya &rarr;
                    </button>
                    <button type="button" @click="startWithAgePreset('latestarter')" class="wealth-btn-secondary h-12 px-5 text-sm">
                        Usia 40+? Cek Strateginya
                    </button>
                </div>
            </div>

            <div class="lg:col-span-6 flex justify-center lg:justify-end">
                <div class="w-full max-w-[460px] rounded-[2rem] bg-[#EBF8F2] p-6 sm:p-8">
                    <div class="rounded-2xl bg-white p-6 shadow-[0_16px_40px_rgba(15,61,62,0.08)] space-y-5">
                        <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3.5">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Simulasi Usia</span>
                            <div class="inline-flex rounded-xl bg-slate-100 p-1 text-xs">
                                <button type="button" @click="heroAgeTab = '21'" class="rounded-lg px-3 py-1 font-semibold transition" :class="heroAgeTab === '21' ? 'bg-[#0F3D3E] text-white' : 'text-slate-600'">21 Thn</button>
                                <button type="button" @click="heroAgeTab = '32'" class="rounded-lg px-3 py-1 font-semibold transition" :class="heroAgeTab === '32' ? 'bg-[#0F3D3E] text-white' : 'text-slate-600'">32 Thn</button>
                                <button type="button" @click="heroAgeTab = '45'" class="rounded-lg px-3 py-1 font-semibold transition" :class="heroAgeTab === '45' ? 'bg-[#0F3D3E] text-white' : 'text-slate-600'">45+ Thn</button>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <p class="text-xs font-bold text-[#059669]" x-text="heroAgePreview.badge"></p>
                            <p class="text-sm sm:text-[15px] font-medium text-slate-700 leading-relaxed" x-text="heroAgePreview.headline"></p>
                        </div>

                        <div class="space-y-3 text-xs pt-1">
                            <div class="space-y-1.5">
                                <div class="flex justify-between font-medium text-slate-600">
                                    <span>Indeks / Saham Sehat</span>
                                    <strong class="num-tabular text-[#0F3D3E]" x-text="`${heroAgePreview.equity}%`"></strong>
                                </div>
                                <div class="h-2.5 w-full rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-[#0F3D3E] transition-all duration-300" :style="`width: ${heroAgePreview.equity}%`"></div>
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <div class="flex justify-between font-medium text-slate-600">
                                    <span>Obligasi / SBN Ritel</span>
                                    <strong class="num-tabular text-[#059669]" x-text="`${heroAgePreview.fixed}%`"></strong>
                                </div>
                                <div class="h-2.5 w-full rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-[#059669] transition-all duration-300" :style="`width: ${heroAgePreview.fixed}%`"></div>
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <div class="flex justify-between font-medium text-slate-600">
                                    <span>Pasar Uang / Dana Darurat</span>
                                    <strong class="num-tabular text-slate-500" x-text="`${heroAgePreview.cash}%`"></strong>
                                </div>
                                <div class="h-2.5 w-full rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-[#64748B] transition-all duration-300" :style="`width: ${heroAgePreview.cash}%`"></div>
                                </div>
                            </div>
                        </div>

                        <button type="button" @click="startWithAgePreset(heroAgePreview.preset)" class="wealth-btn-primary w-full h-11">
                            <span x-text="heroAgePreview.cta"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="rounded-3xl bg-white border border-slate-100 shadow-[0_12px_40px_rgba(15,61,62,0.06)] px-6 py-7 sm:px-10">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8 text-center">
            <div>
                <p class="text-xs font-medium text-slate-400">Modal Terjangkau</p>
                <p class="mt-1.5 text-xl sm:text-2xl font-bold text-[#059669] num-tabular">Mulai Rp 100 rb</p>
                <p class="mt-1 text-xs text-slate-500">Tak perlu menunggu kaya</p>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-400">Lintas Generasi</p>
                <p class="mt-1.5 text-xl sm:text-2xl font-bold text-[#059669] num-tabular">Usia 17 – 60+</p>
                <p class="mt-1 text-xs text-slate-500">Tidak pernah kata terlambat</p>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-400">Prinsip Teruji</p>
                <p class="mt-1.5 text-xl sm:text-2xl font-bold text-[#059669]">Buffett &amp; Housel</p>
                <p class="mt-1 text-xs text-slate-500">Fokus fundamental &amp; mental</p>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-400">Bebas Bias Komisi</p>
                <p class="mt-1.5 text-xl sm:text-2xl font-bold text-[#059669]">100% Netral</p>
                <p class="mt-1 text-xs text-slate-500">Bukan promosi broker</p>
            </div>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200/80 bg-[#F8FAFB] p-6 sm:p-10 space-y-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="space-y-1.5 max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-wider text-[#0F3D3E]">Disiplin Keuangan Langkah Pertama</p>
                <h2 class="font-sans text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                    Catat Pemasukan &amp; Pengeluaranmu
                </h2>
                <p class="text-sm sm:text-base text-slate-600">
                    Ubah kebiasaan mencatat arus kas harian &amp; bulanan menjadi sisa uang dingin siap investasi.
                </p>
            </div>
            <button type="button" @click="clearCashflowEntries()" x-show="cashflowEntries.length > 0" class="text-xs font-semibold text-slate-500 hover:text-[#DC2626] transition shrink-0">
                Kosongkan Catatan
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-5 rounded-2xl bg-white border border-slate-200/80 p-6 space-y-4">
                <div class="grid grid-cols-2 gap-2 rounded-xl bg-slate-100 p-1">
                    <button type="button"
                            @click="cashflowType = 'income'"
                            class="h-10 rounded-lg text-xs sm:text-sm font-semibold transition"
                            :class="cashflowType === 'income' ? 'bg-[#059669] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'">
                        + Pemasukan
                    </button>
                    <button type="button"
                            @click="cashflowType = 'expense'"
                            class="h-10 rounded-lg text-xs sm:text-sm font-semibold transition"
                            :class="cashflowType === 'expense' ? 'bg-[#DC2626] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'">
                        &minus; Pengeluaran
                    </button>
                </div>

                <div class="flex flex-wrap gap-1.5">
                    <button type="button" @click="setCashflowPreset('income', 'Gaji Bulanan', 6000000)" class="wealth-chip text-xs">+ Gaji</button>
                    <button type="button" @click="setCashflowPreset('income', 'Bonus / Freelance', 500000)" class="wealth-chip text-xs">+ Bonus</button>
                    <button type="button" @click="setCashflowPreset('expense', 'Makan Harian', 35000)" class="wealth-chip text-xs">&minus; Makan</button>
                    <button type="button" @click="setCashflowPreset('expense', 'Kopi & Jajan', 25000)" class="wealth-chip text-xs">&minus; Jajan</button>
                    <button type="button" @click="setCashflowPreset('expense', 'Transport & Kos', 1500000)" class="wealth-chip text-xs">&minus; Tagihan</button>
                </div>

                <div class="space-y-3">
                    <div>
                        <label for="cf-title" class="block text-xs font-semibold text-slate-700 mb-1">Keterangan</label>
                        <input id="cf-title" type="text" maxlength="60" x-model="cashflowTitle"
                               @keydown.enter.prevent="addCashflowEntry()"
                               class="wealth-input text-sm"
                               :placeholder="cashflowType === 'income' ? 'Contoh: Gaji, Usaha, Bonus' : 'Contoh: Makan siang, Cicilan, Kopi'">
                    </div>

                    <div>
                        <label for="cf-amount" class="block text-xs font-semibold text-slate-700 mb-1">Nominal</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-500">Rp</span>
                            <input id="cf-amount" type="text" inputmode="numeric"
                                   x-effect="if (document.activeElement !== $el) $el.value = formatThousands(cashflowAmount)"
                                   @focus="$el.value = cashflowAmount ? String(cashflowAmount) : ''; $el.select()"
                                   @input="updateRawCashflowAmount($event.target.value)"
                                   @blur="normalizeCashflowAmount(); $el.value = formatThousands(cashflowAmount)"
                                   @keydown.enter.prevent="addCashflowEntry()"
                                   class="wealth-input num-tabular pl-10 font-semibold">
                        </div>
                    </div>
                </div>

                <button type="button" @click="addCashflowEntry()" class="wealth-btn-primary w-full">
                    Catat ke Buku Kas
                </button>
            </div>

            <div class="lg:col-span-7 rounded-2xl bg-white border border-slate-200/80 p-6 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="rounded-xl border border-emerald-200/80 bg-[#F0FDF7] p-3.5">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-[#065f46]">Pemasukan</p>
                        <p class="mt-1 num-tabular text-base sm:text-lg font-bold text-[#059669]" x-text="formatCompactIDR(cashflowSummary.totalIncome)"></p>
                    </div>
                    <div class="rounded-xl border border-red-200/80 bg-red-50/70 p-3.5">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-red-800">Pengeluaran</p>
                        <p class="mt-1 num-tabular text-base sm:text-lg font-bold text-[#DC2626]" x-text="formatCompactIDR(cashflowSummary.totalExpense)"></p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-[#F8FAFB] p-3.5">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-600">Sisa Uang</p>
                        <p class="mt-1 num-tabular text-base sm:text-lg font-bold"
                           :class="cashflowSummary.surplus >= 0 ? 'text-[#0F3D3E]' : 'text-[#DC2626]'"
                           x-text="formatCompactIDR(cashflowSummary.surplus)"></p>
                    </div>
                </div>

                <div class="rounded-xl border px-3.5 py-2.5 text-xs font-medium flex items-center justify-between gap-2"
                     :class="cashflowSummary.statusTone === 'danger' ? 'border-red-200 bg-red-50 text-red-900' : (cashflowSummary.statusTone === 'warning' ? 'border-amber-200 bg-amber-50 text-amber-900' : (cashflowSummary.statusTone === 'neutral' ? 'border-slate-200 bg-slate-50 text-slate-600' : 'border-emerald-200 bg-[#ecfdf5] text-[#065f46]'))">
                    <span x-text="cashflowSummary.statusText"></span>
                    <span class="num-tabular font-bold shrink-0" x-show="cashflowSummary.totalIncome > 0" x-text="`Tabung ${cashflowSummary.savingRatePct}%`"></span>
                </div>

                <div class="max-h-52 overflow-y-auto divide-y divide-slate-100 pr-1" x-show="cashflowEntries.length > 0">
                    <template x-for="item in cashflowEntries" :key="item.id">
                        <div class="py-2.5 flex items-center justify-between gap-3 text-sm">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-xs font-bold"
                                      :class="item.type === 'income' ? 'bg-[#ecfdf5] text-[#059669]' : 'bg-red-50 text-[#DC2626]'"
                                      x-text="item.type === 'income' ? '+' : '−'"></span>
                                <div class="min-w-0">
                                    <p class="font-medium text-slate-900 truncate" x-text="item.title"></p>
                                    <p class="text-[11px] text-slate-400 num-tabular" x-text="item.date"></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <strong class="num-tabular text-sm"
                                        :class="item.type === 'income' ? 'text-[#059669]' : 'text-[#DC2626]'"
                                        x-text="`${item.type === 'income' ? '+' : '-'}${formatIDR(item.amount)}`"></strong>
                                <button type="button" @click="removeCashflowEntry(item.id)" class="text-slate-400 hover:text-[#DC2626] text-base leading-none px-1" title="Hapus catatan">&times;</button>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="pt-1" x-show="cashflowSummary.surplus >= 100000">
                    <button type="button" @click="applyCashflowToInvestment()" class="wealth-btn-secondary w-full border-[#0F3D3E]/30 text-[#0F3D3E] hover:bg-[#f0f7f7]">
                        <span>Jadikan Sisa <span class="num-tabular font-bold whitespace-nowrap" x-text="formatIDR(cashflowSummary.surplus)"></span> Sebagai Budget Investasi &rarr;</span>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="showCashflowAppreciation" x-transition
             class="rounded-2xl border border-emerald-200 bg-[#F0FDF7] p-5 sm:p-6 flex items-start justify-between gap-4">
            <div class="space-y-2 max-w-3xl">
                <p class="font-sans text-base sm:text-lg font-bold text-[#0F3D3E]">
                    Langkah Kecilmu Hari Ini Sedang Membangun Sejarah Besar.
                </p>
                <p class="text-sm text-slate-700 leading-relaxed">
                    Di tengah dunia yang serba instan dan penuh godaan untuk mengambil jalan pintas, memilih untuk tetap disiplin mencatat dan menjaga komitmen setiap bulan adalah bentuk keberanian yang langka.
                </p>
                <p class="text-sm text-slate-700 leading-relaxed">
                    Setiap catatan yang kamu buat bukan sekadar angka&mdash;itu adalah bukti kendali diri, kesabaran, dan penghormatan terhadap masa depanmu sendiri. Efek bola salju (<em>compounding</em>) tidak pernah dimulai dari satu lompatan raksasa, melainkan dari ketekunan orang-orang seperti kamu yang tetap bertahan saat orang lain menyerah.
                </p>
            </div>
            <button type="button" @click="showCashflowAppreciation = false" class="text-xs font-semibold text-slate-500 hover:text-slate-900 shrink-0 px-2.5 py-1 rounded-lg hover:bg-white/80 transition">
                Tutup
            </button>
        </div>
    </div>

    <div class="rounded-3xl bg-[#F6FAF8] p-7 sm:p-10 space-y-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 border-b border-emerald-900/10 pb-8">
            <div class="space-y-2 max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Belum Terlambat di Usia Matang</p>
                <h2 class="font-sans text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                    90%+ kekayaan Warren Buffett terkumpul setelah usia 65 tahun.
                </h2>
                <p class="text-base text-slate-600 leading-relaxed">
                    Kuncinya bukan siapa yang paling cepat untung, melainkan strategi aman sesuai sisa waktu dan bertahan tanpa panik.
                </p>
            </div>
            <button type="button" @click="startWithAgePreset('latestarter')" class="wealth-btn-primary h-12 px-6 shrink-0">
                Simulasikan Usia 40+ &rarr;
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="rounded-2xl bg-white p-6 shadow-sm flex flex-col justify-between space-y-4">
                <div class="space-y-2">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-[#F0F7F7] text-xs font-bold text-[#0F3D3E]">01</span>
                    <h3 class="text-lg font-bold text-slate-900">Punya Alasan Beli &amp; Jual</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Tulis alasan fundamental &amp; harga wajar sebelum membeli agar terhindar dari FOMO.</p>
                </div>
                <button type="button" @click="setModule('antifomo'); antiFomoTab = 'mos'" class="text-left text-sm font-semibold text-[#059669] hover:underline">
                    Uji Harga Wajar &rarr;
                </button>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm flex flex-col justify-between space-y-4">
                <div class="space-y-2">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-[#ECFDF5] text-xs font-bold text-[#059669]">02</span>
                    <h3 class="text-lg font-bold text-slate-900">Bertahan Saat Krisis</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Bantalan dana darurat &amp; SBN mencegahmu menjual rugi ketika pasar turun tajam.</p>
                </div>
                <button type="button" @click="setModule('krisis'); krisisTab = 'mesinwaktu'" class="text-left text-sm font-semibold text-[#059669] hover:underline">
                    Coba Mesin Waktu Krisis &rarr;
                </button>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm flex flex-col justify-between space-y-4">
                <div class="space-y-2">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-[#F0F7F7] text-xs font-bold text-[#0F3D3E]">03</span>
                    <h3 class="text-lg font-bold text-slate-900">Sabar &amp; Konsisten</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Setoran rutin bulanan jauh lebih efektif daripada sering bertransaksi mengejar tren.</p>
                </div>
                <button type="button" @click="setModule('kalkulator')" class="text-left text-sm font-semibold text-[#059669] hover:underline">
                    Hitung Masa Depanmu &rarr;
                </button>
            </div>
        </div>
    </div>
</section>

<section id="beranda" class="space-y-6">
    <div class="wealth-panel overflow-hidden px-6 py-8 sm:px-10 sm:py-11">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            <div class="lg:col-span-6 space-y-5">
                <span class="inline-flex items-center gap-2 rounded-full bg-[#ECFDF5] border border-emerald-200/80 px-3.5 py-1 text-xs font-semibold text-[#065F46]">
                    <span class="h-2 w-2 rounded-full bg-[#059669]"></span>
                    Netral &amp; Edukatif &bull; Tanpa Jualan Produk
                </span>

                <h1 class="font-sans text-3xl sm:text-5xl font-bold tracking-tight text-slate-900 leading-[1.15]">
                    Investasi Tenang untuk
                    <span class="text-[#059669] underline decoration-emerald-400/70 decoration-4 underline-offset-8">Semua Usia</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                    Mulai muda menang waktu, mulai usia 40+ tetap belum terlambat. Bangun kebiasaan anti-FOMO sebelum menaruh rupiah pertamamu.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <button type="button" @click="setModule('profil')" class="wealth-btn-primary h-12 px-6 text-sm sm:text-base">
                        Rancang Peta Investasi &rarr;
                    </button>
                    <button type="button" @click="startWithAgePreset('latestarter')" class="wealth-btn-secondary h-12 px-5 text-sm">
                        Usia 40+? Cek Strateginya
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-x-5 gap-y-2 pt-2 text-xs font-medium text-slate-500">
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="h-4 w-4 text-[#059669]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
                        Mulai Rp 100 rb/bulan
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="h-4 w-4 text-[#059669]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
                        Data 20 Tahun BEI &amp; SBN
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="h-4 w-4 text-[#059669]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
                        Selaras Edukasi OJK
                    </span>
                </div>
            </div>

            <div class="lg:col-span-6 relative flex justify-center">
                <div class="relative w-full max-w-md rounded-3xl bg-[#E9F7F1] p-5 sm:p-7">
                    <div class="hidden sm:flex items-center gap-2 rounded-2xl bg-white px-3 py-2 shadow-sm border border-emerald-100 w-fit mb-3">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#059669]"></span>
                        <span class="text-xs font-semibold text-slate-700">Simulasi Instan Sesuai Usia</span>
                    </div>

                    <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-md space-y-4">
                        <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-[#0F3D3E]">Pilih Kondisi Saat Ini</span>
                            <div class="inline-flex rounded-xl bg-slate-100 p-0.5 text-xs">
                                <button type="button" @click="heroAgeTab = '21'" class="rounded-lg px-2.5 py-1 font-semibold transition" :class="heroAgeTab === '21' ? 'bg-[#0F3D3E] text-white' : 'text-slate-600'">21 Thn</button>
                                <button type="button" @click="heroAgeTab = '32'" class="rounded-lg px-2.5 py-1 font-semibold transition" :class="heroAgeTab === '32' ? 'bg-[#0F3D3E] text-white' : 'text-slate-600'">32 Thn</button>
                                <button type="button" @click="heroAgeTab = '45'" class="rounded-lg px-2.5 py-1 font-semibold transition" :class="heroAgeTab === '45' ? 'bg-[#0F3D3E] text-white' : 'text-slate-600'">45+ Thn</button>
                            </div>
                        </div>

                        <div class="rounded-xl bg-[#F8FAFB] p-3.5 space-y-1">
                            <p class="text-xs font-bold text-[#059669]" x-text="heroAgePreview.badge"></p>
                            <p class="text-sm font-semibold text-slate-900 leading-snug" x-text="heroAgePreview.headline"></p>
                        </div>

                        <div class="space-y-2.5 text-xs">
                            <div class="space-y-1">
                                <div class="flex justify-between font-medium text-slate-700">
                                    <span>Indeks / Saham Sehat</span>
                                    <strong class="num-tabular text-[#0F3D3E]" x-text="`${heroAgePreview.equity}%`"></strong>
                                </div>
                                <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-[#0F3D3E] transition-all duration-300" :style="`width: ${heroAgePreview.equity}%`"></div>
                                </div>
                            </div>

                            <div class="space-y-1">
                                <div class="flex justify-between font-medium text-slate-700">
                                    <span>Obligasi / SBN Ritel</span>
                                    <strong class="num-tabular text-[#059669]" x-text="`${heroAgePreview.fixed}%`"></strong>
                                </div>
                                <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-[#059669] transition-all duration-300" :style="`width: ${heroAgePreview.fixed}%`"></div>
                                </div>
                            </div>

                            <div class="space-y-1">
                                <div class="flex justify-between font-medium text-slate-700">
                                    <span>Pasar Uang / Dana Darurat</span>
                                    <strong class="num-tabular text-slate-600" x-text="`${heroAgePreview.cash}%`"></strong>
                                </div>
                                <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-[#64748B] transition-all duration-300" :style="`width: ${heroAgePreview.cash}%`"></div>
                                </div>
                            </div>
                        </div>

                        <button type="button" @click="startWithAgePreset(heroAgePreview.preset)" class="wealth-btn-primary w-full">
                            <span x-text="heroAgePreview.cta"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="wealth-panel px-6 py-5">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 text-center">
            <div>
                <p class="text-xs font-medium text-slate-500">Modal Awal Terjangkau</p>
                <p class="mt-1 text-lg sm:text-xl font-bold text-[#059669] num-tabular">Mulai Rp 100 rb</p>
                <p class="mt-0.5 text-xs text-slate-500">Konsisten lebih penting</p>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Inklusif Lintas Generasi</p>
                <p class="mt-1 text-lg sm:text-xl font-bold text-[#059669] num-tabular">Usia 17 – 60+ Thn</p>
                <p class="mt-0.5 text-xs text-slate-500">Tidak pernah kata terlambat</p>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Belajar dari Klasik</p>
                <p class="mt-1 text-lg sm:text-xl font-bold text-[#059669]">Buffett &amp; Housel</p>
                <p class="mt-0.5 text-xs text-slate-500">Fokus fundamental &amp; mental</p>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Bebas Bias Komisi</p>
                <p class="mt-1 text-lg sm:text-xl font-bold text-[#059669]">100% Netral</p>
                <p class="mt-0.5 text-xs text-slate-500">Bukan promosi broker</p>
            </div>
        </div>
    </div>

    <div class="wealth-panel p-6 sm:p-7 bg-[#F0FDF7]/70 border-emerald-200/80">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1.5 max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Belum Terlambat Memulai di Usia Matang</p>
                <h2 class="font-sans text-xl sm:text-2xl font-bold text-slate-900">
                    90%+ kekayaan Warren Buffett terkumpul setelah usia 65 tahun.
                </h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Kuncinya bukan siapa yang paling cepat untung, melainkan strategi aman sesuai sisa waktu, menaikkan setoran bertahap, dan bertahan tanpa panik.
                </p>
            </div>
            <button type="button" @click="startWithAgePreset('latestarter')" class="wealth-btn-primary shrink-0">
                Simulasikan Usia 40+ &rarr;
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="wealth-panel p-5 flex flex-col justify-between space-y-3">
            <div class="space-y-1.5">
                <p class="text-xs font-bold uppercase tracking-wider text-[#0F3D3E]">1. Punya Alasan Beli &amp; Jual</p>
                <h3 class="text-base font-bold text-slate-900">Beli Nilainya, Bukan Ramainya</h3>
                <p class="text-sm text-slate-600 leading-relaxed">Selalu tulis alasan fundamental &amp; harga wajarnya sebelum beli agar tidak ikut-ikutan FOMO.</p>
            </div>
            <button type="button" @click="setModule('antifomo'); antiFomoTab = 'mos'" class="text-left text-xs font-bold text-[#059669] hover:underline">
                Uji Harga Wajar &rarr;
            </button>
        </div>

        <div class="wealth-panel p-5 flex flex-col justify-between space-y-3">
            <div class="space-y-1.5">
                <p class="text-xs font-bold uppercase tracking-wider text-[#0F3D3E]">2. Bertahan Saat Krisis</p>
                <h3 class="text-base font-bold text-slate-900">Pelajaran Psychology of Money</h3>
                <p class="text-sm text-slate-600 leading-relaxed">Dana darurat dan porsi SBN menjaga ketenangan agar kamu tidak terpaksa jual rugi saat pasar merah.</p>
            </div>
            <button type="button" @click="setModule('krisis'); krisisTab = 'mesinwaktu'" class="text-left text-xs font-bold text-[#059669] hover:underline">
                Coba Mesin Waktu Krisis &rarr;
            </button>
        </div>

        <div class="wealth-panel p-5 flex flex-col justify-between space-y-3">
            <div class="space-y-1.5">
                <p class="text-xs font-bold uppercase tracking-wider text-[#0F3D3E]">3. Sabar &amp; Disiplin</p>
                <h3 class="text-base font-bold text-slate-900">Biarkan Waktu Bekerja</h3>
                <p class="text-sm text-slate-600 leading-relaxed">Setoran rutin bulanan jauh mengalahkan trader yang sering keluar-masuk tergerus biaya &amp; emosi.</p>
            </div>
            <button type="button" @click="setModule('kalkulator')" class="text-left text-xs font-bold text-[#059669] hover:underline">
                Hitung Masa Depanmu &rarr;
            </button>
        </div>
    </div>
</section>

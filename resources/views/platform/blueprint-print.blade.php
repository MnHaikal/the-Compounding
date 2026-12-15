<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blueprint Peta Finansial — The Compounding</title>
    @vite(['resources/css/app.css'])
    <link rel="icon" type="image/png" href="{{ asset('logowebb.png') }}?v=1">

</head>
<body class="bg-[#F3F6F5] text-slate-900 py-6 sm:py-8 px-3 sm:px-6 print:bg-white print:p-0">
    @php
        $disclaimerBody = \Illuminate\Support\Str::contains($allocation['disclaimer'], ': ')
            ? \Illuminate\Support\Str::after($allocation['disclaimer'], ': ')
            : $allocation['disclaimer'];
    @endphp

    <div class="no-print mx-auto max-w-[210mm] mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <a href="{{ route('home') }}" class="wealth-btn-secondary w-fit">
            &larr; Kembali ke Halaman Utama
        </a>
        <div class="flex flex-wrap items-center gap-3">
            <span class="text-xs text-slate-500">Tips PDF: Aktifkan <strong>Grafis Latar Belakang</strong> saat menyimpan</span>
            <button type="button" id="print-blueprint-btn" class="wealth-btn-primary">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 9V2h12v7" />
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                    <rect width="12" height="8" x="6" y="14" />
                </svg>
                <span>Cetak / Simpan PDF (A4)</span>
            </button>
        </div>
    </div>

    <article class="mx-auto w-full max-w-[210mm] bg-white p-7 sm:p-10 print:p-0 border border-slate-200/80 print:border-0 rounded-2xl print:rounded-none shadow-sm print:shadow-none space-y-5 print:space-y-4">
        <header class="print-avoid-break flex flex-col sm:flex-row sm:items-start justify-between gap-4 border-b border-slate-200 pb-4">
            <div class="flex items-start gap-3.5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#0F3D3E] text-white mt-0.5">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 19h18" />
                        <path d="M4 16c4.5 0 7.5-2.2 10.5-6.5 1.5-2.2 3-3.8 4.5-4.5" />
                        <path d="M15 5h4v4" />
                    </svg>
                </div>
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#0F3D3E]">The Compounding &bull; Peta Finansial 1-Halaman</p>
                    <h1 class="mt-0.5 font-sans text-2xl font-bold tracking-tight text-slate-900">{{ $label }}</h1>
                    <p class="mt-0.5 text-[13px] text-slate-500">Ringkasan rencana alokasi aset &amp; komitmen investasi berbasis data historis 20 tahun BEI</p>
                </div>
            </div>
            <div class="sm:text-right shrink-0">
                <span class="inline-flex items-center rounded-full bg-[#F0F7F7] border border-[#b3d7d7] px-3 py-1 text-xs font-semibold text-[#0F3D3E]">
                    {{ $allocation['mode_label'] }}
                </span>
                <p class="text-xs text-slate-500 mt-1.5">{{ now('Asia/Jakarta')->format('d M Y • H:i') }} WIB</p>
            </div>
        </header>

        <section class="print-avoid-break grid grid-cols-2 sm:grid-cols-4 print:grid-cols-4 gap-3">
            <div class="rounded-xl border border-slate-200/80 bg-[#F8FAFB] p-3.5">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Usia &amp; Kondisi</p>
                <p class="mt-1 num-tabular text-base font-bold text-slate-900">{{ $age }} Tahun</p>
                <p class="mt-0.5 text-xs text-slate-600 leading-snug">{{ $allocation['persona_label'] }}</p>
            </div>
            <div class="rounded-xl border border-slate-200/80 bg-[#F8FAFB] p-3.5">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Tanggungan</p>
                <p class="mt-1 text-sm font-bold text-slate-900">{{ $burden->shortLabel() }}</p>
                <p class="mt-0.5 text-xs text-slate-600">Dana Darurat {{ $allocation['emergency_fund_months'] }} bln</p>
            </div>
            <div class="rounded-xl border border-slate-200/80 bg-[#F8FAFB] p-3.5">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Tabungan Bulanan</p>
                <p class="mt-1 num-tabular text-base font-bold text-[#0F3D3E]">Rp{{ number_format($monthlyBudget, 0, ',', '.') }}</p>
                <p class="mt-0.5 text-xs text-slate-600">Horison {{ $horizonYears }} Tahun</p>
            </div>
            <div class="rounded-xl border border-slate-200/80 bg-[#F8FAFB] p-3.5">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Skor Likuiditas</p>
                <p class="mt-1 num-tabular text-base font-bold text-slate-900">{{ $allocation['liquidity_flexibility_ratio'] }} / 100</p>
                <p class="mt-0.5 text-xs text-slate-600">{{ $allocation['catch_up_mode'] ? 'Perlindungan 40+' : 'Runway Pertumbuhan' }}</p>
            </div>
        </section>

        <section class="print-avoid-break rounded-2xl border border-slate-200/90 p-5 space-y-3.5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Pembagian Keranjang Aset</h2>
                <span class="num-tabular text-xs font-bold text-[#059669] bg-[#ECFDF5] px-2.5 py-1 rounded-full">
                    Perkiraan Historis: {{ $allocation['weighted_cagr_pct'] }}%/thn
                </span>
            </div>

            <div class="flex h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                @if ($allocation['cash_pct'] > 0)
                    <div class="bg-[#64748B]" style="width: {{ $allocation['cash_pct'] }}%"></div>
                @endif
                @if ($allocation['fixed_pct'] > 0)
                    <div class="bg-[#059669]" style="width: {{ $allocation['fixed_pct'] }}%"></div>
                @endif
                @if ($allocation['equity_pct'] > 0)
                    <div class="bg-[#0F3D3E]" style="width: {{ $allocation['equity_pct'] }}%"></div>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 print:grid-cols-3 gap-3">
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3.5">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#64748B]"></span>
                        <p class="text-xs font-semibold text-slate-700">Pasar Uang / RDPU</p>
                    </div>
                    <p class="num-tabular text-2xl font-bold text-slate-900 mt-1">{{ $allocation['cash_pct'] }}%</p>
                    <p class="num-tabular text-xs font-medium text-slate-600 mt-0.5">Rp{{ number_format(($monthlyBudget * $allocation['cash_pct']) / 100, 0, ',', '.') }}/bln</p>
                </div>
                <div class="rounded-xl border border-emerald-200 bg-[#ECFDF5] p-3.5">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#059669]"></span>
                        <p class="text-xs font-semibold text-[#065F46]">Obligasi / SBN Ritel</p>
                    </div>
                    <p class="num-tabular text-2xl font-bold text-[#065F46] mt-1">{{ $allocation['fixed_pct'] }}%</p>
                    <p class="num-tabular text-xs font-medium text-[#065F46]/80 mt-0.5">Rp{{ number_format(($monthlyBudget * $allocation['fixed_pct']) / 100, 0, ',', '.') }}/bln</p>
                </div>
                <div class="rounded-xl border border-[#b3d7d7] bg-[#F0F7F7] p-3.5">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#0F3D3E]"></span>
                        <p class="text-xs font-semibold text-[#0F3D3E]">Indeks / Saham Sehat</p>
                    </div>
                    <p class="num-tabular text-2xl font-bold text-[#0F3D3E] mt-1">{{ $allocation['equity_pct'] }}%</p>
                    <p class="num-tabular text-xs font-medium text-[#0F3D3E]/80 mt-0.5">Rp{{ number_format(($monthlyBudget * $allocation['equity_pct']) / 100, 0, ',', '.') }}/bln</p>
                </div>
            </div>

            <div class="rounded-xl bg-[#F8FAFB] px-4 py-3 text-[13px] text-slate-700 leading-relaxed">
                {{ $allocation['rationale'] }}
            </div>
        </section>

        <section class="print-avoid-break grid grid-cols-1 md:grid-cols-2 print:grid-cols-2 gap-4">
            <div class="rounded-2xl border border-slate-200/90 p-5 flex flex-col justify-between space-y-3">
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900">Proyeksi Pertumbuhan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $horizonYears }} Thn &bull; Step-Up {{ $stepUpRatePct }}%/thn &bull; {{ number_format($activeReturnPct, 1, ',', '.') }}% p.a.</p>
                </div>

                <div class="divide-y divide-slate-100 text-[13px]">
                    <div class="py-1.5 flex justify-between gap-2">
                        <span class="text-slate-600">Target Dana Tujuan</span>
                        <strong class="num-tabular text-slate-900">Rp{{ number_format($targetFutureValue, 0, ',', '.') }}</strong>
                    </div>
                    <div class="py-1.5 flex justify-between gap-2">
                        <span class="text-slate-600">Uang Modal Sendiri</span>
                        <strong class="num-tabular text-slate-900">Rp{{ number_format($totalPrincipal, 0, ',', '.') }}</strong>
                    </div>
                    <div class="py-1.5 flex justify-between gap-2">
                        <span class="text-slate-600">Hasil Investasi Akhir</span>
                        <strong class="num-tabular text-[#059669]">Rp{{ number_format($projectedNominal, 0, ',', '.') }}</strong>
                    </div>
                    <div class="py-1.5 flex justify-between gap-2">
                        <span class="text-slate-600">Nilai Riil (Inflasi 4,5%)</span>
                        <strong class="num-tabular text-slate-800">Rp{{ number_format($realPurchasingPower, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <div class="rounded-xl bg-[#F0FDF7] border border-emerald-200/80 px-3.5 py-2.5 flex items-center justify-between gap-2 text-[13px]">
                    <span class="font-medium text-[#065F46]">Gaji Pensiun Aman (4%/thn)</span>
                    <strong class="num-tabular text-[#0F3D3E]">Rp{{ number_format($safeMonthlyIncomeReal, 0, ',', '.') }}/bln</strong>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200/90 p-5 flex flex-col justify-between space-y-3">
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900">Hasil Uji Pemahaman Literasi</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Evaluasi kesiapan menghadapi bias &amp; FOMO pasar</p>
                </div>

                <div class="divide-y divide-slate-100 text-[13px]">
                    <div class="py-2 flex justify-between gap-2">
                        <span class="text-slate-600">Pre-Test (Awal)</span>
                        <strong class="num-tabular text-slate-900">{{ $preTest ? "{$preTest->score_correct}/{$preTest->total_questions} (Bias {$preTest->fomo_bias_score}%)" : 'Belum Diisi' }}</strong>
                    </div>
                    <div class="py-2 flex justify-between gap-2">
                        <span class="text-slate-600">Post-Test (Akhir)</span>
                        <strong class="num-tabular text-[#059669]">{{ $postTest ? "{$postTest->score_correct}/{$postTest->total_questions} (Bias {$postTest->fomo_bias_score}%)" : 'Belum Diisi' }}</strong>
                    </div>
                    <div class="py-2 flex justify-between gap-2">
                        <span class="text-slate-600">Logika Compounding</span>
                        <strong class="num-tabular text-slate-900">{{ $postTest ? "{$postTest->compounding_logic_score}%" : ($preTest ? "{$preTest->compounding_logic_score}%" : '—') }}</strong>
                    </div>
                </div>

                <div class="rounded-xl bg-[#F8FAFB] border border-slate-200/80 px-3.5 py-2.5 flex items-center justify-between gap-2 text-[13px]">
                    <span class="font-medium text-slate-600">Orientasi Investasi</span>
                    <strong class="text-[#0F3D3E]">Sabar &amp; Terukur</strong>
                </div>
            </div>
        </section>

        <section class="print-avoid-break rounded-2xl border border-[#0F3D3E]/25 bg-[#F4F8F7] p-5">
            <div class="flex flex-col sm:flex-row print:flex-row sm:items-center print:items-center justify-between gap-5">
                <div class="flex-1">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#0F3D3E]">Komitmen Anti-Panik Pribadi</p>
                    <p class="mt-1.5 font-serif italic text-[14px] text-slate-800 leading-relaxed">
                        "Saya berjanji pada diri sendiri dan keluarga untuk tidak menjual aset produktif karena kepanikan krisis pasar, menjauhi janji imbal hasil &gt;1%/bulan tanpa risiko, serta konsisten menabung sesuai pembagian keranjang aset ini."
                    </p>
                </div>
                <div class="sm:text-right print:text-right shrink-0 sm:border-l print:border-l border-slate-300/80 sm:pl-5 print:pl-5 min-w-[175px]">
                    <span class="inline-block rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $signed ? 'bg-[#ECFDF5] text-[#059669]' : 'bg-amber-100/80 text-amber-800' }}">
                        {{ $signed ? 'Disahkan' : 'Mode Simulasi' }}
                    </span>
                    @if (! empty($signatureData) && preg_match('/^data:image\/png;base64,[A-Za-z0-9+\/=]+$/', $signatureData))
                        <img src="{{ $signatureData }}" alt="Tanda tangan komitmen pribadi" class="sm:ml-auto print:ml-auto mt-2 h-12 w-auto object-contain">
                    @else
                        <img id="printed-signature-img" alt="Tanda tangan komitmen pribadi" class="hidden sm:ml-auto print:ml-auto mt-2 h-12 w-auto object-contain">
                        <div id="printed-signature-line" class="mt-7 mb-1 border-b border-dashed border-slate-400 w-36 sm:ml-auto print:ml-auto"></div>
                    @endif
                    <p class="mt-1 font-semibold text-xs text-slate-900">{{ $signerName }}</p>
                    @if ($signedAt)
                        <p class="text-[11px] text-slate-500">{{ $signedAt }}</p>
                    @endif
                </div>
            </div>
        </section>

        <footer class="print-avoid-break rounded-xl border border-slate-200/80 bg-slate-50 px-4 py-3 text-[11.5px] text-slate-600 leading-relaxed">
            <strong class="text-slate-800">Kepatuhan OJK (Non-Solicitation Guard):</strong> {{ $disclaimerBody }}
        </footer>
    </article>

    <script nonce="{{ $cspNonce }}">
        document.getElementById('print-blueprint-btn')?.addEventListener('click', function () {
            window.print();
        });

        try {
            const sigData = sessionStorage.getItem('the_compounding_signature_png');
            if (sigData && /^data:image\/png;base64,[A-Za-z0-9+/=]+$/.test(sigData)) {
                const img = document.getElementById('printed-signature-img');
                const line = document.getElementById('printed-signature-line');
                if (img) {
                    img.src = sigData;
                    img.classList.remove('hidden');
                    if (line) {
                        line.classList.add('hidden');
                    }
                }
            }
        } catch (_) {
        }
    </script>
</body>
</html>

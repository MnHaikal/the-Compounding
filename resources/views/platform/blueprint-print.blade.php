<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blueprint Peta Finansial — The Compounding</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-[#F8FAFC] text-slate-900 py-8 print:bg-white print:py-0">
    <div class="no-print mx-auto max-w-[210mm] mb-4 px-4 sm:px-0 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('home') }}" class="wealth-btn-secondary">
            &larr; Kembali ke Halaman Utama
        </a>
        <button type="button" id="print-blueprint-btn" class="wealth-btn-primary">
            Cetak / Simpan sebagai PDF (A4)
        </button>
    </div>

    <article class="mx-auto w-full max-w-[210mm] bg-white p-8 sm:p-10 border border-slate-200 print:border-0 print:p-0 rounded-lg print:rounded-none space-y-5">
        <header class="flex items-start justify-between border-b-2 border-[#0F3D3E] pb-4">
            <div class="flex items-start gap-3">
                <svg class="h-8 w-8 shrink-0 text-[#0F3D3E] mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 20h18" />
                    <path d="M4 17c5 0 8-2.5 11-7 1.8-2.7 3.5-4.4 5-5" />
                    <path d="M16 5h4v4" />
                </svg>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E]">The Compounding &bull; Peta Finansial 1-Halaman</p>
                    <h1 class="mt-0.5 font-serif text-2xl font-semibold tracking-tight text-slate-900">{{ $label }}</h1>
                    <p class="text-xs text-slate-600">Ringkasan Alokasi Aset &amp; Komitmen Perilaku Berbasis Data Historis 20 Tahun BEI</p>
                </div>
            </div>
            <div class="text-right text-xs">
                <p class="font-semibold text-slate-900">Strategi Profil</p>
                <p class="text-[#059669] font-semibold">{{ $allocation['mode_label'] }}</p>
                <p class="text-slate-500 mt-0.5">{{ now('Asia/Jakarta')->format('d M Y H:i') }} WIB</p>
            </div>
        </header>

        <section class="grid grid-cols-4 gap-3">
            <div class="rounded-lg border border-slate-200 bg-[#F8FAFC] p-3">
                <p class="text-[11px] font-semibold uppercase text-slate-500">Usia &amp; Kondisi</p>
                <p class="mt-1 num-tabular text-sm font-bold text-slate-900">{{ $age }} Tahun</p>
                <p class="text-xs text-slate-600">{{ $allocation['persona_label'] }}</p>
            </div>
            <div class="rounded-lg border border-slate-200 bg-[#F8FAFC] p-3">
                <p class="text-[11px] font-semibold uppercase text-slate-500">Tanggungan</p>
                <p class="mt-1 text-xs font-bold text-slate-900">{{ $burden->shortLabel() }}</p>
                <p class="text-xs text-slate-600">Dana Darurat {{ $allocation['emergency_fund_months'] }} bln</p>
            </div>
            <div class="rounded-lg border border-slate-200 bg-[#F8FAFC] p-3">
                <p class="text-[11px] font-semibold uppercase text-slate-500">Tabungan Bulanan</p>
                <p class="mt-1 num-tabular text-sm font-bold text-[#0F3D3E]">Rp{{ number_format($monthlyBudget, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-600">Horison {{ $horizonYears }} Tahun</p>
            </div>
            <div class="rounded-lg border border-slate-200 bg-[#F8FAFC] p-3">
                <p class="text-[11px] font-semibold uppercase text-slate-500">Skor Likuiditas</p>
                <p class="mt-1 num-tabular text-sm font-bold text-slate-900">{{ $allocation['liquidity_flexibility_ratio'] }} / 100</p>
                <p class="text-xs text-slate-600">{{ $allocation['catch_up_mode'] ? 'Mode Perlindungan 40+' : 'Runway Pertumbuhan' }}</p>
            </div>
        </section>

        <section class="rounded-lg border border-slate-200 p-4 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Pembagian Keranjang Aset</h2>
                <span class="num-tabular text-xs font-semibold text-[#059669]">Perkiraan Historis: {{ $allocation['weighted_cagr_pct'] }}%/thn</span>
            </div>
            <div class="grid grid-cols-3 gap-3 text-xs">
                <div class="rounded-lg border border-slate-200 bg-[#F8FAFC] p-3">
                    <p class="font-semibold text-slate-800">Pasar Uang / RDPU</p>
                    <p class="num-tabular text-lg font-bold text-slate-900 mt-0.5">{{ $allocation['cash_pct'] }}%</p>
                    <p class="num-tabular text-xs text-slate-600">Rp{{ number_format(($monthlyBudget * $allocation['cash_pct']) / 100, 0, ',', '.') }}/bln</p>
                </div>
                <div class="rounded-lg border border-emerald-200 bg-[#ecfdf5] p-3">
                    <p class="font-semibold text-slate-800">Obligasi / SBN Ritel</p>
                    <p class="num-tabular text-lg font-bold text-[#065f46] mt-0.5">{{ $allocation['fixed_pct'] }}%</p>
                    <p class="num-tabular text-xs text-slate-600">Rp{{ number_format(($monthlyBudget * $allocation['fixed_pct']) / 100, 0, ',', '.') }}/bln</p>
                </div>
                <div class="rounded-lg border border-slate-300 bg-white p-3">
                    <p class="font-semibold text-slate-800">Ekuitas Indeks / Saham Sehat</p>
                    <p class="num-tabular text-lg font-bold text-[#0F3D3E] mt-0.5">{{ $allocation['equity_pct'] }}%</p>
                    <p class="num-tabular text-xs text-slate-600">Rp{{ number_format(($monthlyBudget * $allocation['equity_pct']) / 100, 0, ',', '.') }}/bln</p>
                </div>
            </div>
            <p class="text-xs text-slate-700 leading-relaxed">{{ $allocation['rationale'] }}</p>
        </section>

        <section class="grid grid-cols-2 gap-4">
            <div class="rounded-lg border border-slate-200 p-4 space-y-2">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900">Proyeksi Pertumbuhan ({{ $horizonYears }} Thn &bull; Step-Up {{ $stepUpRatePct }}%/thn &bull; {{ number_format($activeReturnPct, 1, ',', '.') }}% p.a.)</h2>
                <div class="space-y-1.5 text-xs">
                    <div class="flex justify-between"><span class="text-slate-600">Target Dana Tujuan:</span><strong class="num-tabular">Rp{{ number_format($targetFutureValue, 0, ',', '.') }}</strong></div>
                    <div class="flex justify-between"><span class="text-slate-600">Uang Modal Sendiri:</span><strong class="num-tabular">Rp{{ number_format($totalPrincipal, 0, ',', '.') }}</strong></div>
                    <div class="flex justify-between"><span class="text-slate-600">Hasil Investasi Akhir:</span><strong class="num-tabular text-[#059669]">Rp{{ number_format($projectedNominal, 0, ',', '.') }}</strong></div>
                    <div class="flex justify-between"><span class="text-slate-600">Nilai Asli Setelah Inflasi (3,5%):</span><strong class="num-tabular text-[#DC2626]">Rp{{ number_format($realPurchasingPower, 0, ',', '.') }}</strong></div>
                    <div class="flex justify-between border-t border-slate-200 pt-1"><span class="text-slate-600">Gaji Pensiun Aman (4%/thn):</span><strong class="num-tabular text-[#0F3D3E]">Rp{{ number_format($safeMonthlyIncomeReal, 0, ',', '.') }}/bln</strong></div>
                </div>
            </div>

            <div class="rounded-lg border border-slate-200 p-4 space-y-2">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900">Hasil Uji Pemahaman Literasi</h2>
                <div class="space-y-1.5 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-600">Pre-Test (Awal):</span>
                        <strong class="num-tabular">{{ $preTest ? "{$preTest->score_correct}/{$preTest->total_questions} (Bias {$preTest->fomo_bias_score}%)" : 'Belum Diisi' }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-600">Post-Test (Akhir):</span>
                        <strong class="num-tabular text-[#059669]">{{ $postTest ? "{$postTest->score_correct}/{$postTest->total_questions} (Bias {$postTest->fomo_bias_score}%)" : 'Belum Diisi' }}</strong>
                    </div>
                    <div class="flex justify-between border-t border-slate-200 pt-1.5">
                        <span class="text-slate-700 font-semibold">Orientasi Investasi:</span>
                        <strong class="text-[#0F3D3E]">Sabar &amp; Terukur</strong>
                    </div>
                </div>
            </div>
        </section>

        <section class="rounded-lg border-2 border-[#0F3D3E] bg-[#F8FAFC] p-4">
            <div class="flex items-center justify-between gap-4">
                <div class="max-w-lg">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#0F3D3E]">Komitmen Anti-Panik Pribadi</p>
                    <p class="mt-1 text-xs text-slate-700 leading-relaxed">
                        "Saya berjanji pada diri sendiri dan keluarga untuk tidak menjual aset produktif karena kepanikan krisis pasar, menjauhi janji imbal hasil &gt;1%/bulan tanpa risiko, serta konsisten menabung sesuai pembagian keranjang aset ini."
                    </p>
                </div>
                <div class="text-right shrink-0 border-l border-slate-300 pl-4 min-w-[160px]">
                    <p class="text-[10px] uppercase font-semibold text-slate-500">Status</p>
                    <p class="text-xs font-bold {{ $signed ? 'text-[#059669]' : 'text-[#D97706]' }}">
                        {{ $signed ? 'DISAHKAN' : 'SIMULASI' }}
                    </p>
                    @if (! empty($signatureData) && preg_match('/^data:image\/png;base64,[A-Za-z0-9+\/=]+$/', $signatureData))
                        <img src="{{ $signatureData }}" alt="Tanda tangan komitmen pribadi" class="ml-auto mt-1 h-12 w-auto object-contain">
                    @else
                        <img id="printed-signature-img" alt="Tanda tangan komitmen pribadi" class="hidden ml-auto mt-1 h-12 w-auto object-contain">
                    @endif
                    <p class="mt-1 font-medium text-xs text-slate-900">{{ $signerName }}</p>
                    @if ($signedAt)
                        <p class="text-[10px] text-slate-500">{{ $signedAt }}</p>
                    @endif
                </div>
            </div>
        </section>

        <footer class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-[11px] text-amber-950 leading-relaxed">
            <strong>Kepatuhan OJK (Non-Solicitation Guard):</strong> {{ $allocation['disclaimer'] }}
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
                if (img) {
                    img.src = sigData;
                    img.classList.remove('hidden');
                }
            }
        } catch (_) {
        }
    </script>
</body>
</html>

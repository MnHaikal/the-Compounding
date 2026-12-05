<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blueprint Peta Finansial — The Compounding</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-[#eef1f5] text-ink-900 py-8 print:bg-white print:py-0">
    <div class="no-print mx-auto max-w-[210mm] mb-4 px-4 sm:px-0 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('home') }}" class="rounded-xl border border-ink-300 bg-white px-4 py-2 text-xs font-semibold text-ink-800 hover:bg-ink-50 transition">
            &larr; Kembali ke Platform
        </a>
        <button type="button" id="print-blueprint-btn" class="rounded-xl bg-ink-950 px-5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-brand-800 transition">
            Cetak / Ekspor PDF (A4)
        </button>
    </div>

    <article class="mx-auto w-full max-w-[210mm] bg-white p-8 sm:p-10 shadow-lg print:shadow-none print:p-0 border border-ink-200 print:border-0 rounded-2xl print:rounded-none space-y-5">
        <header class="flex items-start justify-between border-b-2 border-ink-950 pb-4">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-ink-950 text-brand-400">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 19h18" />
                        <path d="M4 16c4.5 0 7.5-2.2 10-6.2C16 6.6 18 4.8 20 4" />
                        <path d="M16 4h4v4" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-brand-700">The Compounding &bull; Dokumen Peta Finansial Pribadi</p>
                    <h1 class="mt-0.5 text-xl font-extrabold tracking-tight text-ink-950">{{ $label }}</h1>
                    <p class="text-[11px] text-ink-600">Kalibrasi Alokasi Aset &amp; Ketahanan Perilaku Berbasis Data Historis 20 Tahun BEI</p>
                </div>
            </div>
            <div class="text-right text-[11px]">
                <p class="font-bold text-ink-950">Strategi Profil</p>
                <p class="text-brand-700 font-semibold">{{ $allocation['mode_label'] }}</p>
                <p class="text-ink-500 mt-0.5">{{ now('Asia/Jakarta')->format('d M Y H:i') }} WIB</p>
            </div>
        </header>

        <section class="grid grid-cols-4 gap-3">
            <div class="rounded-xl border border-ink-200 bg-ink-50/70 p-3">
                <p class="text-[10px] font-bold uppercase text-ink-500">Usia &amp; Persona</p>
                <p class="mt-1 tabular-nums-mono text-sm font-extrabold text-ink-950">{{ $age }} Tahun</p>
                <p class="text-[11px] text-ink-600">{{ $allocation['persona_label'] }}</p>
            </div>
            <div class="rounded-xl border border-ink-200 bg-ink-50/70 p-3">
                <p class="text-[10px] font-bold uppercase text-ink-500">Struktur Tanggungan</p>
                <p class="mt-1 text-xs font-extrabold text-ink-950">{{ $burden->shortLabel() }}</p>
                <p class="text-[11px] text-ink-600">Dana Darurat {{ $allocation['emergency_fund_months'] }} bln</p>
            </div>
            <div class="rounded-xl border border-ink-200 bg-ink-50/70 p-3">
                <p class="text-[10px] font-bold uppercase text-ink-500">Setoran Bulanan</p>
                <p class="mt-1 tabular-nums-mono text-sm font-extrabold text-brand-800">Rp{{ number_format($monthlyBudget, 0, ',', '.') }}</p>
                <p class="text-[11px] text-ink-600">Horison {{ $horizonYears }} Tahun</p>
            </div>
            <div class="rounded-xl border border-ink-200 bg-ink-50/70 p-3">
                <p class="text-[10px] font-bold uppercase text-ink-500">Fleksibilitas Likuiditas</p>
                <p class="mt-1 tabular-nums-mono text-sm font-extrabold text-ink-950">{{ $allocation['liquidity_flexibility_ratio'] }} / 100</p>
                <p class="text-[11px] text-ink-600">{{ $allocation['catch_up_mode'] ? 'Catch-Up Mode' : 'Growth Runway' }}</p>
            </div>
        </section>

        <section class="rounded-xl border border-ink-200 p-4 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-xs font-extrabold text-ink-950 uppercase tracking-wider">Matriks Alokasi Kelas Aset Disiplin</h2>
                <span class="tabular-nums-mono text-xs font-bold text-brand-700">Acuan CAGR Tertimbang: {{ $allocation['weighted_cagr_pct'] }}% p.a.</span>
            </div>
            <div class="grid grid-cols-3 gap-3 text-xs">
                <div class="rounded-lg bg-sky-50/70 border border-sky-200 p-3">
                    <p class="font-bold text-ink-900">Pasar Uang / RDPU</p>
                    <p class="tabular-nums-mono text-lg font-extrabold text-sky-900 mt-0.5">{{ $allocation['cash_pct'] }}%</p>
                    <p class="tabular-nums-mono text-[11px] text-ink-600">Rp{{ number_format(($monthlyBudget * $allocation['cash_pct']) / 100, 0, ',', '.') }}/bln</p>
                </div>
                <div class="rounded-lg bg-emerald-50/70 border border-emerald-200 p-3">
                    <p class="font-bold text-ink-900">Pendapatan Tetap / SBN</p>
                    <p class="tabular-nums-mono text-lg font-extrabold text-emerald-900 mt-0.5">{{ $allocation['fixed_pct'] }}%</p>
                    <p class="tabular-nums-mono text-[11px] text-ink-600">Rp{{ number_format(($monthlyBudget * $allocation['fixed_pct']) / 100, 0, ',', '.') }}/bln</p>
                </div>
                <div class="rounded-lg bg-ink-100/80 border border-ink-300 p-3">
                    <p class="font-bold text-ink-900">Ekuitas Indeks / Dividen</p>
                    <p class="tabular-nums-mono text-lg font-extrabold text-ink-950 mt-0.5">{{ $allocation['equity_pct'] }}%</p>
                    <p class="tabular-nums-mono text-[11px] text-ink-600">Rp{{ number_format(($monthlyBudget * $allocation['equity_pct']) / 100, 0, ',', '.') }}/bln</p>
                </div>
            </div>
            <p class="text-[11px] text-ink-700 leading-relaxed">{{ $allocation['rationale'] }}</p>
        </section>

        <section class="grid grid-cols-2 gap-4">
            <div class="rounded-xl border border-ink-200 p-4 space-y-2">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-ink-950">Proyeksi Compounding ({{ $horizonYears }} Tahun)</h2>
                <div class="space-y-1.5 text-xs">
                    <div class="flex justify-between"><span class="text-ink-600">Target Kebebasan Finansial:</span><strong class="tabular-nums-mono">Rp{{ number_format($targetFutureValue, 0, ',', '.') }}</strong></div>
                    <div class="flex justify-between"><span class="text-ink-600">Total Pokok Disetor:</span><strong class="tabular-nums-mono">Rp{{ number_format($totalPrincipal, 0, ',', '.') }}</strong></div>
                    <div class="flex justify-between"><span class="text-ink-600">Proyeksi Nilai Nominal:</span><strong class="tabular-nums-mono text-brand-800">Rp{{ number_format($projectedNominal, 0, ',', '.') }}</strong></div>
                    <div class="flex justify-between"><span class="text-ink-600">Daya Beli Riil (Inflasi 3,5%):</span><strong class="tabular-nums-mono text-amber-800">Rp{{ number_format($realPurchasingPower, 0, ',', '.') }}</strong></div>
                </div>
            </div>

            <div class="rounded-xl border border-ink-200 p-4 space-y-2">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-ink-950">Evaluasi Dampak Literasi Perilaku</h2>
                <div class="space-y-1.5 text-xs">
                    <div class="flex justify-between">
                        <span class="text-ink-600">Asesmen Awal (Pre-Test):</span>
                        <strong class="tabular-nums-mono">{{ $preTest ? "{$preTest->score_correct}/{$preTest->total_questions} (Bias {$preTest->fomo_bias_score}%)" : 'Belum Diisi' }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-ink-600">Asesmen Akhir (Post-Test):</span>
                        <strong class="tabular-nums-mono text-brand-800">{{ $postTest ? "{$postTest->score_correct}/{$postTest->total_questions} (Bias {$postTest->fomo_bias_score}%)" : 'Belum Diisi' }}</strong>
                    </div>
                    <div class="flex justify-between border-t border-ink-200 pt-1.5">
                        <span class="text-ink-700 font-semibold">Orientasi Portofolio:</span>
                        <strong class="text-brand-800">Disiplin Multi-Dekade</strong>
                    </div>
                </div>
            </div>
        </section>

        <section class="rounded-xl border-2 border-ink-950 bg-ink-50/70 p-4">
            <div class="flex items-center justify-between gap-4">
                <div class="max-w-lg">
                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-ink-950">Behavioral Self-Contract (Komitmen Anti-Panik)</p>
                    <p class="mt-1 text-[11px] text-ink-700 leading-relaxed">
                        "Saya berjanji pada diri sendiri dan keluarga untuk tidak menjual aset produktif karena kepanikan krisis pasar, menjauhi janji imbal hasil &gt;1%/bulan tanpa risiko, serta konsisten berinvestasi sesuai peta alokasi ini."
                    </p>
                </div>
                <div class="text-right shrink-0 border-l border-ink-300 pl-4">
                    <p class="text-[10px] uppercase font-bold text-ink-500">Status Pengesahan</p>
                    <p class="text-xs font-extrabold {{ $signed ? 'text-brand-800' : 'text-amber-800' }}">
                        {{ $signed ? 'DISAHKAN SECARA DIGITAL' : 'DRAFT SIMULASI' }}
                    </p>
                    <p class="mt-1 font-mono text-xs font-bold text-ink-950">{{ $signerName }}</p>
                    @if ($signedAt)
                        <p class="text-[10px] text-ink-500">{{ $signedAt }}</p>
                    @endif
                </div>
            </div>
        </section>

        <footer class="rounded-lg border border-amber-200 bg-amber-50/70 p-3 text-[10px] text-amber-950 leading-relaxed">
            <strong>Kepatuhan Regulasi OJK (Non-Solicitation Guard):</strong> {{ $allocation['disclaimer'] }}
        </footer>
    </article>

    <script nonce="{{ $cspNonce }}">
        document.getElementById('print-blueprint-btn')?.addEventListener('click', function () {
            window.print();
        });
    </script>
</body>
</html>

<?php

namespace App\Services;

use App\Enums\BurdenCategory;
use App\Models\AssetClass;
use Illuminate\Support\Facades\Schema;
use Throwable;

class AssetAllocationService
{
    public const DEFAULT_BENCHMARKS = [
        'RDPU' => 5.15,
        'SBN' => 6.40,
        'GOLD' => 8.25,
        'INDEX_STOCK' => 11.50,
    ];

    /** @var array<string, float>|null */
    private ?array $resolvedBenchmarks = null;

    public const POJK_DISCLAIMER = 'Penafian Kepatuhan POJK (Non-Solicitation Guard): Seluruh proyeksi alokasi kelas aset dan simulasi matematis pada platform The Compounding bersifat edukatif semata, berbasis data historis terkurasi 20 tahun, tidak merujuk pada kode saham individual tertentu, bukan merupakan rekomendasi jual/beli efek, dan tidak bertindak sebagai penasihat investasi berbayar maupun perantara pedagang efek sesuai ketentuan Otoritas Jasa Keuangan (OJK).';

    /**
     * Compute deterministic asset allocation matrix calibrated by age, family burden,
     * investment purpose horizon, and financial readiness (debt / emergency buffer).
     *
     * @return array{
     *     cash_pct: float,
     *     fixed_pct: float,
     *     equity_pct: float,
     *     catch_up_mode: bool,
     *     debt_priority_mode: bool,
     *     mode_label: string,
     *     persona_label: string,
     *     liquidity_flexibility_ratio: float,
     *     emergency_fund_months: int,
     *     weighted_cagr_pct: float,
     *     rationale: string,
     *     disclaimer: string
     * }
     */
    public function calculate(
        int $age,
        BurdenCategory $burden,
        float $monthlyBudget,
        string $purposeGoal = 'pensiun',
        bool $hasHighInterestDebt = false,
        bool $hasStarterEmergency = true
    ): array {
        $age = max(17, min(65, $age));
        $catchUpMode = $age >= 40;

        if ($hasHighInterestDebt) {
            $cash = 80.0;
            $fixed = 20.0;
            $equity = 0.0;
            $emergencyMonths = 6;
            $modeLabel = 'Mode Prioritas Pelunasan Utang';
            $personaLabel = 'Fokus Pemulihan Arus Kas';
            $rationale = 'Karena masih ada utang konsumtif berbunga >15%/tahun, porsi saham ditahan ke 0%. Fokuskan 80% arus kas ke dana likuid untuk mempercepat pelunasan utang dan 20% cadangan aman, karena bunga utangmu lebih tinggi daripada rata-rata imbal hasil saham.';
        } elseif ($purposeGoal === 'rumah') {
            $cash = $hasStarterEmergency ? 35.0 : 50.0;
            $fixed = $hasStarterEmergency ? 45.0 : 35.0;
            $equity = $hasStarterEmergency ? 20.0 : 15.0;
            $emergencyMonths = $burden === BurdenCategory::SANDWICH_GENERATION ? 12 : 6;
            $modeLabel = 'Proteksi DP Rumah (Horison Pendek 3–5 Thn)';
            $personaLabel = 'Perencana Pembelian Aset Rumah';
            $rationale = 'Dana pembelian rumah dalam 3–5 tahun tidak boleh terpapar gejolak pasar saham secara dominan. Mayoritas dana (80%–85%) diamankan di RDPU dan SBN Ritel agar nilai DP tetap utuh saat dibutuhkan.';
        } else {
            if ($burden === BurdenCategory::SANDWICH_GENERATION) {
                if ($catchUpMode) {
                    $cash = 25.0;
                    $fixed = 45.0;
                    $equity = 30.0;
                    $modeLabel = 'Sabuk Pengaman Sandwich + Catch-Up Mode';
                    $rationale = 'Prioritas utama melindungi arus kas dua generasi sekaligus mengamankan modal menjelang usia pensiun 59 tahun (BPJS JP 2025+). Porsi RDPU (25%) dan SBN Ritel (45%) menjaga likuiditas, sementara 30% dialokasikan pada ekuitas dividen stabil.';
                } else {
                    $cash = 22.0;
                    $fixed = 45.0;
                    $equity = 33.0;
                    $modeLabel = 'Sabuk Pengaman Finansial Sandwich';
                    $rationale = 'Beban tanggungan ganda (anak & orang tua) mewajibkan bantalan kas/RDPU 22% dan SBN 45% agar keluarga tidak terpaksa mencairkan aset saham saat kebutuhan mendadak.';
                }
                $emergencyMonths = 12;
                $personaLabel = 'Pejuang Sandwich Generation';
            } elseif ($catchUpMode) {
                if ($burden === BurdenCategory::MARRIED_WITH_CHILDREN) {
                    $cash = 20.0;
                    $fixed = 48.0;
                    $equity = 32.0;
                    $emergencyMonths = 9;
                } else {
                    $cash = 15.0;
                    $fixed = 47.0;
                    $equity = 38.0;
                    $emergencyMonths = 6;
                }
                $modeLabel = 'Catch-Up Mode (Proteksi Modal 40+)';
                $rationale = 'Di usia 40+ tahun, waktu pemulihan dari koreksi pasar tajam lebih singkat. Fokus diarahkan ke perlindungan modal (62%–68% di RDPU & SBN) serta akselerasi melalui Step-Up DCA dan emiten dividen stabil.';
                $personaLabel = 'Pekerja Usia Matang / Late Starter';
            } elseif ($age <= 25) {
                if ($burden === BurdenCategory::MARRIED_WITH_CHILDREN) {
                    $cash = 10.0;
                    $fixed = 20.0;
                    $equity = 70.0;
                    $emergencyMonths = 6;
                } else {
                    $cash = 5.0;
                    $fixed = 20.0;
                    $equity = 75.0;
                    $emergencyMonths = 4;
                }
                $modeLabel = 'Memenangkan Waktu (Runway Muda)';
                $rationale = 'Horizon 30+ tahun sebelum usia pensiun 59 tahun memberi keunggulan majemuk terbesar. Porsi ekuitas/indeks 70%–75% memaksimalkan pertumbuhan jangka panjang dengan 20% jangkar SBN.';
                $personaLabel = 'Gen Z / Pemula Usia 17–25';
            } else {
                if ($burden === BurdenCategory::MARRIED_WITH_CHILDREN) {
                    $cash = 15.0;
                    $fixed = 35.0;
                    $equity = 50.0;
                    $emergencyMonths = 8;
                    $modeLabel = 'Seimbang Keluarga Muda';
                    $rationale = 'Menyeimbangkan kebutuhan pendidikan anak dan pertumbuhan kekayaan jangka panjang melalui komposisi 50% ekuitas indeks dan 50% kombinasi SBN Ritel & pasar uang.';
                } else {
                    $cash = 10.0;
                    $fixed = 25.0;
                    $equity = 65.0;
                    $emergencyMonths = 6;
                    $modeLabel = 'Akselerasi Karir Awal';
                    $rationale = 'Fleksibilitas tanggungan tinggi dengan runway >19 tahun sebelum usia pensiun 59 memungkinkan porsi pertumbuhan 65% ekuitas indeks yang ditopang 35% aset stabil.';
                }
                $personaLabel = 'Pekerja Produktif Usia 26–39';
            }

            if ($purposeGoal === 'pendidikan' && $equity > 45.0) {
                $shift = $equity - 45.0;
                $equity = 45.0;
                $fixed += $shift;
                $modeLabel .= ' • Penyesuaian Dana Pendidikan';
                $rationale .= ' Porsi ekuitas dibatasi maksimal 45% agar dana pendidikan anak tetap terjaga oleh SBN Ritel.';
            }

            if (! $hasStarterEmergency && $cash < 25.0) {
                $needed = min(20.0, 25.0 - $cash);
                $fromEquity = min($equity, $needed);
                $cash += $fromEquity;
                $equity -= $fromEquity;
                $modeLabel = 'Bangun Dana Darurat Awal';
                $rationale .= ' Karena dana darurat dasar 1–3 bulan belum terkumpul, porsi pasar uang (RDPU) diperbesar terlebih dahulu.';
            }
        }

        $burdenFactor = match ($burden) {
            BurdenCategory::SINGLE => 1.0,
            BurdenCategory::MARRIED_WITH_CHILDREN => 0.78,
            BurdenCategory::SANDWICH_GENERATION => 0.60,
        };
        if ($hasHighInterestDebt) {
            $burdenFactor *= 0.55;
        }
        $budgetScore = min(1.0, log10(max(100000, $monthlyBudget) / 100000 + 1) / 2.2);
        $flexibilityRatio = round(($burdenFactor * 60) + ($budgetScore * 40), 1);

        $benchmarks = $this->resolveBenchmarks();
        $weightedCagr = round(
            (($cash / 100) * $benchmarks['RDPU'])
            + (($fixed / 100) * $benchmarks['SBN'])
            + (($equity / 100) * $benchmarks['INDEX_STOCK']),
            2
        );

        return [
            'cash_pct' => $cash,
            'fixed_pct' => $fixed,
            'equity_pct' => $equity,
            'catch_up_mode' => $catchUpMode,
            'debt_priority_mode' => $hasHighInterestDebt,
            'mode_label' => $modeLabel,
            'persona_label' => $personaLabel,
            'liquidity_flexibility_ratio' => $flexibilityRatio,
            'emergency_fund_months' => $emergencyMonths,
            'weighted_cagr_pct' => $weightedCagr,
            'rationale' => $rationale,
            'disclaimer' => self::POJK_DISCLAIMER,
        ];
    }

    /**
     * Resolve benchmark CAGRs from asset_classes table when booted, with safe defaults for unit tests.
     *
     * @return array{RDPU: float, SBN: float, GOLD: float, INDEX_STOCK: float}
     */
    private function resolveBenchmarks(): array
    {
        if ($this->resolvedBenchmarks !== null) {
            return $this->resolvedBenchmarks;
        }

        $benchmarks = self::DEFAULT_BENCHMARKS;

        try {
            if (function_exists('app') && app()->bound('db') && Schema::hasTable('asset_classes')) {
                $dbRates = AssetClass::query()->pluck('default_benchmark_cagr', 'code')->all();
                foreach ($benchmarks as $code => $fallback) {
                    if (isset($dbRates[$code])) {
                        $benchmarks[$code] = (float) $dbRates[$code];
                    }
                }
            }
        } catch (Throwable) {
            // Keep default historical benchmarks when running outside a booted DB context.
        }

        $this->resolvedBenchmarks = $benchmarks;

        return $benchmarks;
    }
}

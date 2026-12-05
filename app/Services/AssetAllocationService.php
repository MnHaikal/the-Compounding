<?php

namespace App\Services;

use App\Enums\BurdenCategory;

class AssetAllocationService
{
    public const POJK_DISCLAIMER = 'Penafian Kepatuhan POJK (Non-Solicitation Guard): Seluruh proyeksi alokasi kelas aset dan simulasi matematis pada platform The Compounding bersifat edukatif semata, berbasis data historis terkurasi 20 tahun, tidak merujuk pada kode saham individual tertentu, bukan merupakan rekomendasi jual/beli efek, dan tidak bertindak sebagai penasihat investasi berbayar maupun perantara pedagang efek sesuai ketentuan Otoritas Jasa Keuangan (OJK).';

    /**
     * Compute deterministic asset allocation matrix and behavioral flags per FR-A1, FR-A2, FR-A3.
     *
     * @return array{
     *     cash_pct: float,
     *     fixed_pct: float,
     *     equity_pct: float,
     *     catch_up_mode: bool,
     *     mode_label: string,
     *     persona_label: string,
     *     liquidity_flexibility_ratio: float,
     *     emergency_fund_months: int,
     *     weighted_cagr_pct: float,
     *     rationale: string,
     *     disclaimer: string
     * }
     */
    public function calculate(int $age, BurdenCategory $burden, float $monthlyBudget): array
    {
        $age = max(17, min(65, $age));
        $catchUpMode = $age >= 40;

        if ($burden === BurdenCategory::SANDWICH_GENERATION) {
            if ($catchUpMode) {
                $cash = 25.0;
                $fixed = 45.0;
                $equity = 30.0;
                $modeLabel = 'Sabuk Pengaman Sandwich + Catch-Up Mode';
                $rationale = 'Prioritas utama melindungi arus kas dua generasi sekaligus mengamankan nilai modal menjelang usia pensiun 56 tahun. Porsi pasar uang (25%) dan SBN Ritel (45%) menjaga likuiditas darurat, sementara 30% dialokasikan pada ekuitas dividen stabil (dividend aristocrats).';
            } else {
                $cash = 22.0;
                $fixed = 45.0;
                $equity = 33.0;
                $modeLabel = 'Sabuk Pengaman Finansial Sandwich Generation';
                $rationale = 'Beban tanggungan ganda (anak & orang tua) mewajibkan bantalan kas/RDPU 22% dan jangkar pendapatan tetap 45% agar keluarga tidak terpaksa mencairkan aset saham saat krisis atau kebutuhan medis mendadak.';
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
            $modeLabel = 'Catch-Up Mode (Proteksi Modal & Dividen Stabil)';
            $rationale = 'Di usia 40+ tahun, waktu pemulihan dari koreksi pasar tajam lebih singkat. Fokus bergeser ke perlindungan modal (62%–68% di RDPU & SBN) serta akselerasi melalui disiplin setoran berkala (Step-Up DCA) dan emiten dividen stabil, bukan spekulasi berisiko tinggi.';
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
            $modeLabel = 'Eksponensial Runway Muda (Growth Compounder)';
            $rationale = 'Horizon waktu 30+ tahun sebelum usia pensiun 56 memberi keunggulan runway terbesar. Alokasi ekuitas/indeks 70%–75% memaksimalkan pertumbuhan majemuk jangka panjang dengan 20% jangkar SBN dan 5%–10% dana likuid.';
            $personaLabel = 'Gen Z Pemilik KTP Baru';
        } else {
            if ($burden === BurdenCategory::MARRIED_WITH_CHILDREN) {
                $cash = 15.0;
                $fixed = 35.0;
                $equity = 50.0;
                $emergencyMonths = 8;
                $modeLabel = 'Keseimbangan Keluarga Muda (Balanced Builder)';
                $rationale = 'Menyeimbangkan kebutuhan pendidikan anak dan pertumbuhan kekayaan jangka panjang melalui porsi seimbang 50% ekuitas indeks dan 50% kombinasi SBN Ritel & pasar uang.';
            } else {
                $cash = 10.0;
                $fixed = 25.0;
                $equity = 65.0;
                $emergencyMonths = 6;
                $modeLabel = 'Akselerasi Karir Awal (Core Compounder)';
                $rationale = 'Fleksibilitas tanggungan masih tinggi dengan runway >16 tahun sebelum usia 56, memungkinkan porsi pertumbuhan 65% ekuitas indeks yang ditopang 35% aset stabil.';
            }
            $personaLabel = 'Pekerja Produktif Usia 26–39 Tahun';
        }

        $burdenFactor = match ($burden) {
            BurdenCategory::SINGLE => 1.0,
            BurdenCategory::MARRIED_WITH_CHILDREN => 0.78,
            BurdenCategory::SANDWICH_GENERATION => 0.60,
        };
        $budgetScore = min(1.0, log10(max(100000, $monthlyBudget) / 100000 + 1) / 2.2);
        $flexibilityRatio = round(($burdenFactor * 60) + ($budgetScore * 40), 1);

        $weightedCagr = round(
            (($cash / 100) * 5.15) + (($fixed / 100) * 6.40) + (($equity / 100) * 11.50),
            2
        );

        return [
            'cash_pct' => $cash,
            'fixed_pct' => $fixed,
            'equity_pct' => $equity,
            'catch_up_mode' => $catchUpMode,
            'mode_label' => $modeLabel,
            'persona_label' => $personaLabel,
            'liquidity_flexibility_ratio' => $flexibilityRatio,
            'emergency_fund_months' => $emergencyMonths,
            'weighted_cagr_pct' => $weightedCagr,
            'rationale' => $rationale,
            'disclaimer' => self::POJK_DISCLAIMER,
        ];
    }
}

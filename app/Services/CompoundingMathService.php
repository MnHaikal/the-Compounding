<?php

namespace App\Services;

class CompoundingMathService
{
    // Rata-rata historis inflasi Indonesia 20 tahun BPS (2006-2025: 4,54% aritmatik / 4,51% geometrik)
    public const INFLATION_ANNUAL = 0.045;

    /**
     * Exact parity with financial-engine.js forwardSimulation.
     *
     * @return array{
     *     total_principal: float,
     *     projected_nominal: float,
     *     real_purchasing_power: float,
     *     safe_monthly_income_nominal: float,
     *     safe_monthly_income_real: float
     * }
     */
    public function projectForwardDca(
        float $monthlyBudget,
        int $horizonYears,
        float $annualReturnPct,
        float $stepUpRatePct = 0.0
    ): array {
        $years = max(1, min(50, $horizonYears));
        $baseMonthly = max(10000.0, $monthlyBudget);
        $stepUp = max(0.0, min(15.0, $stepUpRatePct)) / 100.0;
        $annualReturn = max(0.0, min(50.0, $annualReturnPct)) / 100.0;
        $monthlyRate = pow(1 + $annualReturn, 1 / 12) - 1;

        $cumulativePrincipal = 0.0;
        $nominalBalance = 0.0;

        for ($y = 1; $y <= $years; $y++) {
            $yearlyMonthlyDeposit = $baseMonthly * pow(1 + $stepUp, $y - 1);
            for ($m = 0; $m < 12; $m++) {
                $cumulativePrincipal += $yearlyMonthlyDeposit;
                $nominalBalance = ($nominalBalance + $yearlyMonthlyDeposit) * (1 + $monthlyRate);
            }
        }

        $realPurchasingPower = $nominalBalance / pow(1 + self::INFLATION_ANNUAL, $years);

        return [
            'total_principal' => round($cumulativePrincipal),
            'projected_nominal' => round($nominalBalance),
            'real_purchasing_power' => round($realPurchasingPower),
            'safe_monthly_income_nominal' => round(($nominalBalance * 0.04) / 12),
            'safe_monthly_income_real' => round(($realPurchasingPower * 0.04) / 12),
        ];
    }
}

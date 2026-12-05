<?php

namespace Tests\Unit;

use App\Enums\BurdenCategory;
use App\Services\AssetAllocationService;
use PHPUnit\Framework\TestCase;

class AssetAllocationServiceTest extends TestCase
{
    public function test_gen_z_single_receives_high_equity_runway_allocation(): void
    {
        $service = new AssetAllocationService;
        $result = $service->calculate(21, BurdenCategory::SINGLE, 500000);

        $this->assertFalse($result['catch_up_mode']);
        $this->assertSame(5.0, $result['cash_pct']);
        $this->assertSame(20.0, $result['fixed_pct']);
        $this->assertSame(75.0, $result['equity_pct']);
        $this->assertSame(100.0, $result['cash_pct'] + $result['fixed_pct'] + $result['equity_pct']);
        $this->assertStringContainsString('POJK', $result['disclaimer']);
    }

    public function test_sandwich_generation_receives_safety_belt_allocation(): void
    {
        $service = new AssetAllocationService;
        $result = $service->calculate(32, BurdenCategory::SANDWICH_GENERATION, 3500000);

        $this->assertGreaterThanOrEqual(20.0, $result['cash_pct']);
        $this->assertLessThanOrEqual(25.0, $result['cash_pct']);
        $this->assertGreaterThanOrEqual(40.0, $result['fixed_pct']);
        $this->assertLessThanOrEqual(50.0, $result['fixed_pct']);
        $this->assertGreaterThanOrEqual(30.0, $result['equity_pct']);
        $this->assertLessThanOrEqual(35.0, $result['equity_pct']);
        $this->assertSame(100.0, $result['cash_pct'] + $result['fixed_pct'] + $result['equity_pct']);
    }

    public function test_age_forty_plus_activates_catch_up_capital_preservation(): void
    {
        $service = new AssetAllocationService;
        $result = $service->calculate(45, BurdenCategory::MARRIED_WITH_CHILDREN, 6000000);

        $this->assertTrue($result['catch_up_mode']);
        $defensiveSum = $result['cash_pct'] + $result['fixed_pct'];
        $this->assertGreaterThanOrEqual(60.0, $defensiveSum);
        $this->assertLessThanOrEqual(70.0, $defensiveSum);
        $this->assertGreaterThanOrEqual(30.0, $result['equity_pct']);
        $this->assertLessThanOrEqual(40.0, $result['equity_pct']);
    }
}

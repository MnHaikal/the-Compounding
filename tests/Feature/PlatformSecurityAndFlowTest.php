<?php

namespace Tests\Feature;

use App\Enums\BurdenCategory;
use App\Enums\EmotionalState;
use App\Models\DisciplineLog;
use App\Models\SavedBlueprint;
use App\Models\User;
use App\Services\CompoundingMathService;
use Database\Seeders\AssetClassSeeder;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\HistoricalCrisisSeeder;
use Database\Seeders\ValuationCaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlatformSecurityAndFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            AssetClassSeeder::class,
            HistoricalCrisisSeeder::class,
            ValuationCaseSeeder::class,
        ]);
    }

    public function test_home_page_renders_with_strict_security_headers_and_seeded_data(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('The Compounding');
        $response->assertSee('Krisis Moneter Asia');
        $response->assertSee('CASE-FCA1');
        $response->assertDontSee('FR-A1');
        $response->assertDontSee('FR-B1');

        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Cross-Origin-Opener-Policy', 'same-origin');
        $this->assertStringContainsString("frame-ancestors 'none'", (string) $response->headers->get('Content-Security-Policy'));
        $this->assertStringContainsString("object-src 'none'", (string) $response->headers->get('Content-Security-Policy'));
    }

    public function test_guest_cannot_create_blueprint_or_discipline_log(): void
    {
        $this->postJson('/blueprints', [])->assertStatus(401);
        $this->postJson('/discipline-logs', [])->assertStatus(401);
    }

    public function test_blueprint_creation_validates_strictly_and_ignores_tampered_allocations(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/blueprints', [
            'blueprint_label' => 'Test',
            'profile_age' => 12,
            'burden_category' => 9,
            'purpose_goal' => 'pensiun',
            'has_high_interest_debt' => false,
            'has_starter_emergency' => true,
            'monthly_budget' => 500000,
            'target_future_value' => 1000000000,
            'target_horizon_years' => 20,
            'step_up_rate_pct' => 5,
            'expected_return_pct' => 10,
            'behavioral_contract_signed' => true,
            'contract_signer_name' => 'Test User',
        ])->assertStatus(422);

        $this->actingAs($user)->postJson('/blueprints', [
            'blueprint_label' => 'Invalid Signature Payload',
            'profile_age' => 30,
            'burden_category' => 0,
            'purpose_goal' => 'pensiun',
            'has_high_interest_debt' => false,
            'has_starter_emergency' => true,
            'monthly_budget' => 1000000,
            'target_future_value' => 1000000000,
            'target_horizon_years' => 20,
            'step_up_rate_pct' => 5,
            'expected_return_pct' => 10,
            'behavioral_contract_signed' => true,
            'contract_signer_name' => 'Test User',
            'contract_signature_data' => 'data:image/svg+xml;base64,PHN2Zz4=',
        ])->assertStatus(422);

        $validPng = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=';

        $res = $this->actingAs($user)->postJson('/blueprints', [
            'blueprint_label' => 'Blueprint Sandwich Valid',
            'profile_age' => 32,
            'burden_category' => 2,
            'purpose_goal' => 'pensiun',
            'has_high_interest_debt' => false,
            'has_starter_emergency' => true,
            'monthly_budget' => 3000000,
            'target_future_value' => 3000000000,
            'target_horizon_years' => 24,
            'step_up_rate_pct' => 8,
            'expected_return_pct' => 8.4,
            'allocation_equity_pct' => 99,
            'behavioral_contract_signed' => true,
            'contract_signer_name' => 'Budi Santoso',
            'contract_signature_data' => $validPng,
        ]);

        $res->assertStatus(201);
        $this->assertDatabaseHas('saved_blueprints', [
            'user_id' => $user->id,
            'allocation_cash_pct' => 22.00,
            'allocation_fixed_pct' => 45.00,
            'allocation_equity_pct' => 33.00,
            'step_up_rate_pct' => 8.00,
            'behavioral_contract_signed' => true,
        ]);
    }

    public function test_idor_protection_prevents_accessing_or_deleting_other_users_records(): void
    {
        $owner = User::factory()->create();
        $attacker = User::factory()->create();

        $blueprint = SavedBlueprint::create([
            'user_id' => $owner->id,
            'blueprint_label' => 'Private Plan',
            'profile_age' => 28,
            'burden_category' => BurdenCategory::SINGLE,
            'monthly_budget' => 2000000,
            'target_future_value' => 2000000000,
            'target_horizon_years' => 25,
            'allocation_cash_pct' => 10,
            'allocation_fixed_pct' => 25,
            'allocation_equity_pct' => 65,
            'behavioral_contract_signed' => true,
            'contract_signer_name' => 'Owner',
            'contract_signed_at' => now(),
        ]);

        $log = DisciplineLog::create([
            'user_id' => $owner->id,
            'log_date' => now()->toDateString(),
            'nominal_invested' => 2000000,
            'target_asset_class' => 'INDEX_STOCK',
            'disciplined_status' => true,
            'emotional_state' => EmotionalState::TENANG,
        ]);

        $this->actingAs($attacker)->get("/blueprint/print/{$blueprint->id}")->assertStatus(403);
        $this->actingAs($attacker)->deleteJson("/blueprints/{$blueprint->id}")->assertStatus(403);
        $this->actingAs($attacker)->deleteJson("/discipline-logs/{$log->id}")->assertStatus(403);

        $this->actingAs($owner)->get("/blueprint/print/{$blueprint->id}")->assertStatus(200);
    }

    public function test_literacy_quiz_submission_and_xss_escaping(): void
    {
        $res = $this->postJson('/literacy/submit', [
            'stage' => 'PRE_TEST',
            'answers' => [
                'q1' => 'a',
                'q2' => 'b',
                'q3' => 'c',
                'q4' => 'a',
                'q5' => 'b',
            ],
        ]);

        $res->assertStatus(201)
            ->assertJsonPath('assessment.score_correct', 5)
            ->assertJsonPath('assessment.fomo_bias_score', 0);

        $xssPrint = $this->get('/blueprint/print?label='.urlencode('<script>alert(1)</script>'));
        $xssPrint->assertStatus(200);
        $xssPrint->assertDontSee('<script>alert(1)</script>', false);
        $xssPrint->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);

        $math = new CompoundingMathService;
        $expected = $math->projectForwardDca(1500000, 25, 11.5, 8.0);
        $formattedExpected = 'Rp'.number_format($expected['projected_nominal'], 0, ',', '.');
        $parityPrint = $this->get('/blueprint/print?monthly_budget=1500000&horizon=25&expected_return=11.5&step_up=8');
        $parityPrint->assertStatus(200);
        $parityPrint->assertSee($formattedExpected);
    }

    public function test_auth_rate_limiter_blocks_brute_force_attempts(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post('/login', [
                'email' => 'victim@example.com',
                'password' => 'wrong-password',
            ])->assertStatus(302);
        }

        $this->post('/login', [
            'email' => 'victim@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }

    public function test_user_can_register_login_use_demo_and_log_discipline_entries(): void
    {
        $registerRes = $this->post('/register', [
            'name' => 'Raka Pratama',
            'email' => 'raka@example.com',
            'password' => 'AmanSekali2026',
            'password_confirmation' => 'AmanSekali2026',
        ]);

        $registerRes->assertRedirect('/');
        $this->assertAuthenticated();

        $logRes = $this->postJson('/discipline-logs', [
            'log_date' => now()->toDateString(),
            'nominal_invested' => 1500000,
            'target_asset_class' => 'INDEX_STOCK',
            'disciplined_status' => true,
            'emotional_state' => 'Tenang',
            'reflection_note' => 'Setoran rutin bulan pertama.',
        ]);

        $logRes->assertStatus(201)
            ->assertJsonPath('summary.current_streak', 1)
            ->assertJsonPath('summary.compliance_rate_pct', 100);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_demo_judge_login_loads_seeded_blueprint_and_habit_logs(): void
    {
        $this->seed(DemoUserSeeder::class);

        $res = $this->post('/demo-login');
        $res->assertRedirect('/');
        $this->assertAuthenticated();

        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('Dewan Juri &amp; Tamu Demo', false);
        $home->assertSee('Peta Kebebasan Finansial');
    }
}

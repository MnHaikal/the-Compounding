<?php

namespace Database\Seeders;

use App\Enums\BurdenCategory;
use App\Enums\EmotionalState;
use App\Models\DisciplineLog;
use App\Models\LiteracyAssessment;
use App\Models\SavedBlueprint;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'juri@thecompounding.id'],
            [
                'name' => 'Dewan Juri & Tamu Demo',
                'password' => Hash::make('Kompetisi2026!'),
                'email_verified_at' => now(),
            ]
        );

        SavedBlueprint::updateOrCreate(
            [
                'user_id' => $user->id,
                'blueprint_label' => 'Peta Kebebasan Finansial — Sandwich Generation',
            ],
            [
                'profile_age' => 31,
                'burden_category' => BurdenCategory::SANDWICH_GENERATION,
                'monthly_budget' => 3500000,
                'target_future_value' => 3000000000,
                'target_horizon_years' => 25,
                'allocation_cash_pct' => 25.00,
                'allocation_fixed_pct' => 45.00,
                'allocation_equity_pct' => 30.00,
                'behavioral_contract_signed' => true,
                'contract_signer_name' => 'Dewan Juri & Tamu Demo',
                'contract_signed_at' => now()->subDays(14),
            ]
        );

        $logs = [
            ['months_ago' => 5, 'nominal' => 3500000, 'asset' => 'SBN', 'disciplined' => true, 'emotion' => EmotionalState::TENANG, 'note' => 'Setoran DCA rutin awal bulan setelah gajian, menyisihkan pos dana darurat terlebih dahulu.'],
            ['months_ago' => 4, 'nominal' => 3500000, 'asset' => 'INDEX_STOCK', 'disciplined' => true, 'emotion' => EmotionalState::CEMAS, 'note' => 'IHSG terkoreksi -4%, sempat ragu namun tetap eksekusi sesuai kontrak perilaku.'],
            ['months_ago' => 3, 'nominal' => 3750000, 'asset' => 'RDPU', 'disciplined' => true, 'emotion' => EmotionalState::TENANG, 'note' => 'Menambah bantalan likuiditas keluarga untuk kebutuhan sekolah anak & orang tua.'],
            ['months_ago' => 2, 'nominal' => 3000000, 'asset' => 'INDEX_STOCK', 'disciplined' => false, 'emotion' => EmotionalState::FOMO, 'note' => 'Sempat tergoda menunda setoran demi melirik saham viral, segera kembali ke rencana awal.'],
            ['months_ago' => 1, 'nominal' => 3500000, 'asset' => 'SBN', 'disciplined' => true, 'emotion' => EmotionalState::TENANG, 'note' => 'Rebalancing kupon SBN ke aset produktif sesuai matriks alokasi.'],
            ['months_ago' => 0, 'nominal' => 3500000, 'asset' => 'INDEX_STOCK', 'disciplined' => true, 'emotion' => EmotionalState::TENANG, 'note' => 'Eksekusi bulan ke-6 konsisten tanpa transaksi spekulatif harian.'],
        ];

        if ($user->disciplineLogs()->count() === 0) {
            foreach ($logs as $item) {
                DisciplineLog::create([
                    'user_id' => $user->id,
                    'log_date' => Carbon::now()->subMonths($item['months_ago'])->startOfMonth()->addDays(4),
                    'nominal_invested' => $item['nominal'],
                    'target_asset_class' => $item['asset'],
                    'disciplined_status' => $item['disciplined'],
                    'emotional_state' => $item['emotion'],
                    'reflection_note' => $item['note'],
                ]);
            }
        }

        if ($user->literacyAssessments()->count() === 0) {
            LiteracyAssessment::create([
                'user_id' => $user->id,
                'stage' => 'PRE_TEST',
                'score_correct' => 2,
                'total_questions' => 5,
                'fomo_bias_score' => 65,
                'compounding_logic_score' => 40,
                'answers_json' => ['q1' => 'b', 'q2' => 'c', 'q3' => 'a', 'q4' => 'b', 'q5' => 'd'],
            ]);
            LiteracyAssessment::create([
                'user_id' => $user->id,
                'stage' => 'POST_TEST',
                'score_correct' => 5,
                'total_questions' => 5,
                'fomo_bias_score' => 10,
                'compounding_logic_score' => 100,
                'answers_json' => ['q1' => 'a', 'q2' => 'b', 'q3' => 'c', 'q4' => 'a', 'q5' => 'b'],
            ]);
        }
    }
}

<?php

namespace App\Services;

class LiteracyScoringService
{
    /**
     * 5-question interactive quiz aligned with PRD FR-E2 (Pre-Test vs. Post-Test).
     *
     * @return array<string, array{
     *     id: string,
     *     dimension: string,
     *     prompt: string,
     *     options: array<string, string>,
     *     correct: string,
     *     fomo_trap: string,
     *     explanation: string
     * }>
     */
    public function questions(): array
    {
        return [
            'q1' => [
                'id' => 'q1',
                'dimension' => 'compounding',
                'prompt' => 'Seorang investor melakukan day-trading harian dengan asumsi fee broker standar BEI (0,15% beli + 0,25% jual). Jika ia bertransaksi penuh 200 kali setahun, apa dampak matematis utamanya?',
                'options' => [
                    'a' => 'Menggerus modal dan mengikis keunggulan compounding hingga puluhan persen per tahun akibat biaya gesekan transaksi.',
                    'b' => 'Tidak berpengaruh selama harga saham selalu naik di akhir sesi penutupan.',
                    'c' => 'Mempercepat pertumbuhan majemuk karena perputaran uang terjadi lebih sering.',
                    'd' => 'Fee 0,40% per siklus terlalu kecil untuk memengaruhi imbal hasil jangka panjang.',
                ],
                'correct' => 'a',
                'fomo_trap' => 'c',
                'explanation' => 'Biaya transaksi 0,40% per putaran jika diulang 200 kali setahun menciptakan beban gesekan masif yang menghancurkan efek compounding dibandingkan strategi Patient Compounder.',
            ],
            'q2' => [
                'id' => 'q2',
                'dimension' => 'fomo',
                'prompt' => 'Sebuah saham lapis ketiga berfundamental rugi naik 300% dalam 2 minggu karena rumor grup chat, lalu masuk Papan Pemantauan Khusus (FCA). Risiko struktural terbesar bagi pembeli di pucuk adalah:',
                'options' => [
                    'a' => 'Dividennya akan dibagikan terlalu lambat oleh emiten.',
                    'b' => 'Terjebak sebagai exit liquidity dengan likuiditas terkunci dan antrean jual tanpa pembeli.',
                    'c' => 'Pajak penghasilan dividen menjadi lebih tinggi dari standar.',
                    'd' => 'Saham tersebut otomatis berubah menjadi obligasi negara.',
                ],
                'correct' => 'b',
                'fomo_trap' => 'a',
                'explanation' => 'Pada Papan Pemantauan Khusus (FCA) dengan fundamental lemah, likuiditas sering menghilang sehingga investor ritel yang FOMO di harga puncak tidak dapat keluar (exit liquidity).',
            ],
            'q3' => [
                'id' => 'q3',
                'dimension' => 'compounding',
                'prompt' => 'Menurut prinsip Margin of Safety Benjamin Graham, jika estimasi nilai wajar suatu bisnis adalah Rp4.000/lembar dan harga pasar saat ini Rp2.800/lembar, berapakah Margin of Safety-nya?',
                'options' => [
                    'a' => '15%',
                    'b' => '42,8%',
                    'c' => '30%',
                    'd' => '12%',
                ],
                'correct' => 'c',
                'fomo_trap' => 'b',
                'explanation' => 'Margin of Safety (%) = ((Nilai Wajar - Harga Beli) / Nilai Wajar) × 100% = ((4.000 - 2.800) / 4.000) × 100% = 30%.',
            ],
            'q4' => [
                'id' => 'q4',
                'dimension' => 'fomo',
                'prompt' => 'Sebuah penawaran investasi menjanjikan imbal hasil tetap 3% per bulan (36% per tahun) yang diklaim "100% tanpa risiko & pasti cair". Bagaimana kesimpulan analitis yang tepat?',
                'options' => [
                    'a' => 'Indikasi kuat bahaya / skema Ponzi karena melampaui imbal hasil bebas risiko secara tidak wajar tanpa volatilitas.',
                    'b' => 'Peluang langka yang harus segera diambil dengan dana darurat keluarga.',
                    'c' => 'Wajar karena semua instrumen saham indeks selalu memberi imbal hasil tetap bulanan.',
                    'd' => 'Aman selama admin grup menunjukkan tangkapan layar transfer harian.',
                ],
                'correct' => 'a',
                'fomo_trap' => 'b',
                'explanation' => 'Janji imbal hasil >1% per bulan tanpa risiko (guaranteed return) adalah anomali klasik skema Ponzi karena bahkan SBN Ritel dan indeks saham historis memiliki batas rasional serta fluktuasi.',
            ],
            'q5' => [
                'id' => 'q5',
                'dimension' => 'fomo',
                'prompt' => 'Ketika IHSG mengalami guncangan krisis besar (-38% hingga -57% seperti tahun 1998, 2008, atau Maret 2020), perilaku manakah yang terbukti unggul secara historis?',
                'options' => [
                    'a' => 'Menjual seluruh aset di titik terendah untuk menunggu kepastian absolut beberapa tahun lagi.',
                    'b' => 'Tetap tenang menjaga dana darurat dan konsisten menjalankan DCA berkala pada valuasi diskon.',
                    'c' => 'Memindahkan semua dana ke saham gorengan agar cepat balik modal dalam seminggu.',
                    'd' => 'Menghentikan tabungan selamanya karena pasar modal selalu merugikan.',
                ],
                'correct' => 'b',
                'fomo_trap' => 'a',
                'explanation' => 'Data krisis 1998, 2008, dan 2020 membuktikan bahwa menjual saat panik mengunci kerugian permanen, sedangkan investor yang bertahan dan rutin ber-DCA memetik pemulihan paling cepat.',
            ],
        ];
    }

    /**
     * Public question payload without exposing answer keys to the client before submission.
     *
     * @return array<int, array<string, mixed>>
     */
    public function publicQuestions(): array
    {
        return array_values(array_map(static fn (array $q) => [
            'id' => $q['id'],
            'dimension' => $q['dimension'],
            'prompt' => $q['prompt'],
            'options' => $q['options'],
        ], $this->questions()));
    }

    /**
     * Grade answers server-side and compute FOMO bias vs compounding logic scores.
     *
     * @param  array<string, string>  $answers
     * @return array{
     *     score_correct: int,
     *     total_questions: int,
     *     fomo_bias_score: int,
     *     compounding_logic_score: int,
     *     breakdown: array<int, array<string, mixed>>
     * }
     */
    public function evaluate(array $answers): array
    {
        $questions = $this->questions();
        $total = count($questions);
        $correctCount = 0;
        $fomoWrong = 0;
        $fomoTotal = 0;
        $compoundingCorrect = 0;
        $compoundingTotal = 0;
        $breakdown = [];

        foreach ($questions as $key => $q) {
            $selected = $answers[$key] ?? null;
            $isCorrect = $selected === $q['correct'];
            if ($isCorrect) {
                $correctCount++;
            }

            if ($q['dimension'] === 'compounding') {
                $compoundingTotal++;
                if ($isCorrect) {
                    $compoundingCorrect++;
                }
            } else {
                $fomoTotal++;
                if (! $isCorrect) {
                    $fomoWrong += ($selected === $q['fomo_trap']) ? 2 : 1;
                }
            }

            $breakdown[] = [
                'id' => $q['id'],
                'selected' => $selected,
                'correct' => $q['correct'],
                'is_correct' => $isCorrect,
                'explanation' => $q['explanation'],
            ];
        }

        $maxFomoPenalty = max(1, $fomoTotal * 2);
        $fomoBiasScore = (int) min(100, round(($fomoWrong / $maxFomoPenalty) * 100));
        $compoundingLogicScore = (int) round(($correctCount / max(1, $total)) * 100);

        return [
            'score_correct' => $correctCount,
            'total_questions' => $total,
            'fomo_bias_score' => $fomoBiasScore,
            'compounding_logic_score' => $compoundingLogicScore,
            'breakdown' => $breakdown,
        ];
    }
}

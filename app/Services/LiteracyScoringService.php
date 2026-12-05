<?php

namespace App\Services;

class LiteracyScoringService
{
    public function questions(string $stage = 'PRE_TEST'): array
    {
        if ($stage === 'POST_TEST') {
            return [
                'q1' => [
                    'id' => 'q1',
                    'dimension' => 'compounding',
                    'prompt' => 'Dua karyawan menabung Rp1.500.000/bulan selama 35 tahun di instrumen berkinerja sama. Budi hanya membeli 1x sebulan (fee 0,15%), sedangkan Andi melakukan jual-beli penuh 12x setahun (0,40% per siklus) dan sering panik keluar saat pasar turun. Mengapa hasil akhir Budi jauh lebih besar?',
                    'options' => [
                        'a' => 'Karena transaksi yang terlalu sering mengundang keberuntungan jangka pendek.',
                        'b' => 'Karena biaya transaksi berulang dan kesalahan waktu jual-beli memotong efek bunga berbunga secara eksponensial.',
                        'c' => 'Karena membeli 1x sebulan membebaskan investor dari risiko penurunan harga selamanya.',
                        'd' => 'Karena selisih biaya 0,40% tidak memengaruhi hasil di atas 10 tahun.',
                    ],
                    'correct' => 'b',
                    'fomo_trap' => 'a',
                    'explanation' => 'Gesekan biaya transaksi berulang (0,15% beli + 0,25% jual) dan loss aversion menggerus pokok yang seharusnya bertumbuh majemuk selama 35 tahun.',
                ],
                'q2' => [
                    'id' => 'q2',
                    'dimension' => 'fomo',
                    'prompt' => 'Sebuah emiten berutang tinggi (DER > 3x) dan arus kas operasi negatif empat tahun berturut-turut mendadak naik 250% karena isu media sosial, lalu terkena suspensi dan masuk Papan Pemantauan Khusus (FCA). Apa sikap investor nilai yang tepat?',
                    'options' => [
                        'a' => 'Ikut membeli sedikit di puncak agar tidak ketinggalan reli lanjutan.',
                        'b' => 'Mengabaikan arus kas negatif selama volume transaksi harian masih ramai.',
                        'c' => 'Menghindari sepenuhnya karena risiko likuiditas terkunci dan menjadi exit liquidity.',
                        'd' => 'Menggunakan dana darurat keluarga untuk rata-rata turun (average down).',
                    ],
                    'correct' => 'c',
                    'fomo_trap' => 'a',
                    'explanation' => 'Saham berfundamental rugi di papan FCA rentan kehilangan likuiditas pembeli, mengunci modal ritel di harga pucuk.',
                ],
                'q3' => [
                    'id' => 'q3',
                    'dimension' => 'compounding',
                    'prompt' => 'Sebuah bisnis sehat memiliki estimasi nilai wajar Rp6.000/lembar, namun karena sentimen pasar negatif sementara, harga pasarnya turun menjadi Rp4.200/lembar. Berapakah Margin of Safety yang tersedia?',
                    'options' => [
                        'a' => '18%',
                        'b' => '30%',
                        'c' => '42,9%',
                        'd' => '25%',
                    ],
                    'correct' => 'b',
                    'fomo_trap' => 'c',
                    'explanation' => 'Margin of Safety (%) = ((6.000 - 4.200) / 6.000) × 100% = (1.800 / 6.000) × 100% = 30%.',
                ],
                'q4' => [
                    'id' => 'q4',
                    'dimension' => 'fomo',
                    'prompt' => 'Anda ditawari program titip dana yang menjanjikan imbal hasil tetap 2% per minggu (~8,6% per bulan) dengan jaminan modal 100% aman dan bonus rekrut teman. Apa status evaluasinya?',
                    'options' => [
                        'a' => 'Layak dicoba selama pencairan bulan pertama berjalan lancar.',
                        'b' => 'Sangat wajar karena sebanding dengan kupon SBN Ritel negara.',
                        'c' => 'Aman selama memakai kontrak perjanjian di grup pesan instan.',
                        'd' => 'Anomali berbahaya berindikasi skema Ponzi karena melampaui imbal hasil riil tanpa risiko.',
                    ],
                    'correct' => 'd',
                    'fomo_trap' => 'a',
                    'explanation' => 'Imbal hasil >1%/bulan yang diklaim pasti aman (guaranteed return) ditambah bonus rekrutmen adalah ciri klasik skema Ponzi.',
                ],
                'q5' => [
                    'id' => 'q5',
                    'dimension' => 'fomo',
                    'prompt' => 'Mengingat sejarah IHSG pada 1998, 2008, dan Maret 2020 (ketika indeks turun 38%–57% sebelum akhirnya pulih ke puncak baru), strategi manakah yang melindungi sekaligus menumbuhkan kekayaan jangka panjang?',
                    'options' => [
                        'a' => 'Menjual seluruh portofolio di titik terendah dan menyimpannya di kas tanpa rencana masuk kembali.',
                        'b' => 'Menyiapkan dana darurat di RDPU/SBN sejak awal agar tetap tenang melanjutkan DCA rutin saat krisis.',
                        'c' => 'Meminjam pinjaman online berbunga tinggi untuk membeli saham saat pasar jatuh.',
                        'd' => 'Mengganti seluruh alokasi pensiun ke saham lapis ketiga berisiko tinggi agar cepat balik modal.',
                    ],
                    'correct' => 'b',
                    'fomo_trap' => 'a',
                    'explanation' => 'Sabuk pengaman dana darurat mencegah penjualan panik di dasar krisis dan memungkinkan akumulasi unit lebih banyak pada harga diskon.',
                ],
            ];
        }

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
                'explanation' => 'Biaya transaksi 0,40% per putaran jika diulang 200 kali setahun menciptakan beban gesekan masif yang menghancurkan efek compounding.',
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
                'explanation' => 'Pada Papan Pemantauan Khusus (FCA) dengan fundamental lemah, likuiditas sering menghilang sehingga investor ritel yang FOMO di puncak tidak bisa keluar.',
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
                'explanation' => 'Margin of Safety (%) = ((4.000 - 2.800) / 4.000) × 100% = 30%.',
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
                'explanation' => 'Janji imbal hasil >1% per bulan tanpa risiko adalah anomali klasik skema Ponzi karena instrumen legal selalu memiliki batas rasional.',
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
                'explanation' => 'Data krisis 1998, 2008, dan 2020 membuktikan bahwa menjual saat panik mengunci kerugian permanen, sedangkan investor DCA rutin pulih lebih cepat.',
            ],
        ];
    }

    public function publicQuestions(string $stage = 'PRE_TEST'): array
    {
        return array_values(array_map(static fn (array $q) => [
            'id' => $q['id'],
            'dimension' => $q['dimension'],
            'prompt' => $q['prompt'],
            'options' => $q['options'],
        ], $this->questions($stage)));
    }

    public function evaluate(array $answers, string $stage = 'PRE_TEST'): array
    {
        $questions = $this->questions($stage);
        $total = count($questions);
        $correctCount = 0;
        $fomoWrong = 0;
        $fomoTotal = 0;
        $breakdown = [];

        foreach ($questions as $key => $q) {
            $selected = $answers[$key] ?? null;
            $isCorrect = $selected === $q['correct'];
            if ($isCorrect) {
                $correctCount++;
            }

            if ($q['dimension'] !== 'compounding') {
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

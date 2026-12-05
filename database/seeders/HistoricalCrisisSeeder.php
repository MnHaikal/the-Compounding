<?php

namespace Database\Seeders;

use App\Models\HistoricalCrisis;
use Illuminate\Database\Seeder;

class HistoricalCrisisSeeder extends Seeder
{
    public function run(): void
    {
        $crises = [
            [
                'crisis_name' => 'Krisis Moneter Asia (Krismon 1998)',
                'period_year' => '1997-1998',
                'ihsg_max_drawdown_pct' => 57.40,
                'recovery_duration_months' => 30,
                'lesson_learned' => 'Meski IHSG tertekan hingga -57,4% dan suku bunga melonjak tajam, investor yang mempertahankan alokasi dana darurat (tidak terpaksa menjual aset di dasar krisis) serta tetap melakukan DCA bertahap berhasil mengakumulasi unit kepemilikan pada valuasi ekstrem murah dan membalikkan kerugian penuh saat siklus pemulihan ekonomi berjalan.',
                'context_data' => [
                    'macro_context' => 'Depresiasi Rupiah ekstrem, restrukturisasi perbankan, dan lonjakan BI/SBI rate hingga di atas 60%.',
                    'labels' => ['Jul 97', 'Okt 97', 'Jan 98', 'Apr 98', 'Jul 98', 'Sep 98', 'Jan 99', 'Jul 99', 'Jan 00', 'Jul 00', 'Jan 01', 'Jul 01'],
                    'index_points' => [100.0, 74.2, 58.5, 51.0, 46.8, 42.6, 54.4, 78.1, 86.5, 92.3, 104.2, 118.6],
                    'bottom_index_pos' => 5,
                    'recovery_note' => 'Pemulihan penuh titik awal tercapai setelah ~30 bulan; investor DCA mencapai titik impas (breakeven) 14 bulan lebih cepat dibanding investor lump-sum tanpa setoran lanjutan.',
                ],
            ],
            [
                'crisis_name' => 'Krisis Keuangan Global (Subprime Mortgage)',
                'period_year' => '2008',
                'ihsg_max_drawdown_pct' => 51.80,
                'recovery_duration_months' => 16,
                'lesson_learned' => 'Koreksi >50% dalam hitungan bulan akibat kepanikan likuiditas global menciptakan fenomena Mr. Market yang irasional. Menjual di titik panik Oktober–November 2008 mengunci kerugian permanen, sedangkan disiplin DCA sepanjang periode diskon justru mempercepat pertumbuhan kekayaan bersih pada reli 2009–2010.',
                'context_data' => [
                    'macro_context' => 'Kolapsnya Lehman Brothers memicu arus keluar dana asing serentak dan suspensi sementara BEI pada Oktober 2008.',
                    'labels' => ['Jan 08', 'Mar 08', 'Mei 08', 'Jul 08', 'Sep 08', 'Nov 08', 'Jan 09', 'Mar 09', 'Jun 09', 'Sep 09', 'Des 09', 'Mar 10'],
                    'index_points' => [100.0, 91.5, 88.2, 81.4, 66.8, 48.2, 49.8, 53.6, 74.5, 89.2, 98.4, 112.7],
                    'bottom_index_pos' => 5,
                    'recovery_note' => 'Pemulihan dari dasar November 2008 ke level pra-krisis berlangsung dalam 16 bulan; investor DCA sudah berbalik untung bersih hanya 9 bulan pasca-dasar.',
                ],
            ],
            [
                'crisis_name' => 'Pandemi COVID-19 & Trading Halt BEI',
                'period_year' => '2020',
                'ihsg_max_drawdown_pct' => 37.90,
                'recovery_duration_months' => 11,
                'lesson_learned' => 'Penurunan tercepat dalam sejarah modern pasar modal dengan trading halt berulang pada Maret 2020 menguji ketahanan psikologis investor ritel. Mereka yang memelihara kontrak perilaku (Behavioral Self-Contract) dan terus menyetor DCA di kuartal II 2020 memanen rebound tajam kurang dari 1 tahun.',
                'context_data' => [
                    'macro_context' => 'Pembatasan mobilitas global dan kepanikan likuiditas memicu trading halt IHSG berulang kali di Maret 2020.',
                    'labels' => ['Jan 20', 'Feb 20', 'Mar 20', 'Apr 20', 'Mei 20', 'Jul 20', 'Sep 20', 'Nov 20', 'Jan 21', 'Mar 21', 'Jun 21', 'Sep 21'],
                    'index_points' => [100.0, 91.8, 62.1, 74.6, 75.3, 81.9, 77.4, 89.1, 95.8, 101.4, 103.6, 110.2],
                    'bottom_index_pos' => 2,
                    'recovery_note' => 'IHSG bangkit berbentuk V dalam ~11 bulan dari puncak ke pemulihan; investor yang terus melakukan DCA selama Maret–September 2020 melampaui nilai awal pada November 2020.',
                ],
            ],
        ];

        foreach ($crises as $crisis) {
            HistoricalCrisis::updateOrCreate(
                ['period_year' => $crisis['period_year']],
                $crisis
            );
        }
    }
}

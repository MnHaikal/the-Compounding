<?php

namespace Database\Seeders;

use App\Enums\ValuationCaseType;
use App\Models\ValuationCase;
use Illuminate\Database\Seeder;

class ValuationCaseSeeder extends Seeder
{
    public function run(): void
    {
        $cases = [
            [
                'emiten_symbol' => 'CASE-FCA1',
                'case_type' => ValuationCaseType::FCA_TRAP,
                'title' => 'Emiten A (Studi Kasus Historis): Euforia Gorengan Lapis Ketiga & Jebakan FCA',
                'description' => 'Arketipe emiten lapis ketiga berkapitalisasi kecil dengan rugi operasional beruntun, rasio utang tinggi, dan lonjakan harga 400%+ akibat narasi rumor media sosial. Ketika likuiditas mengering, saham terdorong ke Papan Pemantauan Khusus dengan mekanisme Full Call Auction (FCA), mengunci investor ritel sebagai exit liquidity.',
                'fair_value_estimate' => 65.00,
                'market_price_peak' => 540.00,
                'financial_outcome_metrics' => [
                    'sector' => 'Aneka Industri Spekulatif (Studi Anonim)',
                    'per_ratio' => 'Negatif (-42,5x)',
                    'pbv_ratio' => '8,30x',
                    'roe_pct' => '-19,4%',
                    'der_ratio' => '3,85x',
                    'operating_cash_flow' => 'Negatif 4 tahun berturut-turut',
                    'dividend_history' => 'Tidak pernah membagikan dividen (0%)',
                    'fca_status' => 'Masuk Papan Pemantauan Khusus (FCA) — Auto Reject Bawah berjilid, antrean jual terkunci',
                    'three_year_outcome' => '-88,5% kerugian modal dari harga puncak euforia',
                    'red_flags' => [
                        'Valuasi pasar 8,3x nilai buku tanpa laba riil',
                        'Volume transaksi mendadak melonjak oleh rumor tanpa keterbukaan informasi BEI',
                        'Arus kas operasi negatif dibiayai utang jangka pendek',
                    ],
                ],
            ],
            [
                'emiten_symbol' => 'CASE-VAL1',
                'case_type' => ValuationCaseType::VALUE_COMPOUNDER,
                'title' => 'Emiten B (Studi Kasus Historis): Compounder Fundamental Kuat & Margin of Safety',
                'description' => 'Arketipe emiten berkapitalisasi besar dengan keunggulan kompetitif (economic moat), margin laba bersih stabil, arus kas operasional positif di atas laba bersih, serta rekam jejak pembagian dividen konsisten lebih dari 15 tahun. Terakumulasi ketika pasar terkoreksi di bawah nilai intrinsik konservatif.',
                'fair_value_estimate' => 5800.00,
                'market_price_peak' => 3950.00,
                'financial_outcome_metrics' => [
                    'sector' => 'Infrastruktur Keuangan & Konsumer Utama (Studi Anonim)',
                    'per_ratio' => '11,2x (Di bawah rata-rata historis 15x)',
                    'pbv_ratio' => '1,65x',
                    'roe_pct' => '18,6%',
                    'der_ratio' => '0,45x',
                    'operating_cash_flow' => 'Positif konsisten > 110% dari laba bersih',
                    'dividend_history' => 'Rasio dividen 45% dengan imbal hasil dividen ~4,8% p.a.',
                    'fca_status' => 'Papan Utama Likuid (Indeks IDX30) — Transaksi reguler berlikuiditas tinggi',
                    'three_year_outcome' => '+54,2% apresiasi harga wajar + akumulasi dividen tunai',
                    'green_flags' => [
                        'Harga beli menawarkan Margin of Safety ~31,9% terhadap nilai intrinsik',
                        'Utang konservatif dan rasio cakupan bunga sangat aman',
                        'Pertumbuhan laba per saham (EPS) organik 9–11% per tahun',
                    ],
                ],
            ],
            [
                'emiten_symbol' => 'CASE-FCA2',
                'case_type' => ValuationCaseType::FCA_TRAP,
                'title' => 'Emiten C (Studi Kasus Historis): Backdoor Listing & Valuasi Ilusi Tanpa Arus Kas',
                'description' => 'Kasus historis perusahaan berpendapatan stagnan yang melambung akibat isu aksi korporasi tanpa realisasi kontrak mengikat. Investor pemula membeli tanpa memeriksa laporan arus kas, lalu terjebak suspensi bursa berkepanjangan hingga berujung ke papan pemantauan.',
                'fair_value_estimate' => 110.00,
                'market_price_peak' => 890.00,
                'financial_outcome_metrics' => [
                    'sector' => 'Jasa & Perdagangan Kecil (Studi Anonim)',
                    'per_ratio' => '215,0x',
                    'pbv_ratio' => '12,10x',
                    'roe_pct' => '1,2%',
                    'der_ratio' => '2,90x',
                    'operating_cash_flow' => 'Negatif (piutang macet meningkat)',
                    'dividend_history' => '0%',
                    'fca_status' => 'Suspensi perdagangan 6 bulan -> Masuk Papan FCA',
                    'three_year_outcome' => '-84,3% nilai portofolio tergerus tanpa likuiditas keluar',
                    'red_flags' => [
                        'PER > 200x dengan ROE hanya 1,2%',
                        'Piutang pihak berelasi membengkak tanpa konversi kas',
                        'Narasi target harga fantastis di grup chat berbayar',
                    ],
                ],
            ],
            [
                'emiten_symbol' => 'CASE-VAL2',
                'case_type' => ValuationCaseType::VALUE_COMPOUNDER,
                'title' => 'Emiten D (Studi Kasus Historis): Dividend Aristocrat Siklus Defensif',
                'description' => 'Perusahaan barang kebutuhan pokok dengan kekuatan penentuan harga (pricing power) saat inflasi tinggi. Pada saat pasar mengalami tekanan makro sementara, harga saham terdiskon 28% dari estimasi nilai wajar arus kas terdiskonto (DCF) konservatif.',
                'fair_value_estimate' => 3200.00,
                'market_price_peak' => 2300.00,
                'financial_outcome_metrics' => [
                    'sector' => 'Konsumer Primer (Studi Anonim)',
                    'per_ratio' => '12,8x',
                    'pbv_ratio' => '1,90x',
                    'roe_pct' => '16,2%',
                    'der_ratio' => '0,32x',
                    'operating_cash_flow' => 'Positif & stabil sepanjang siklus ekonomi',
                    'dividend_history' => 'Dividen meningkat bertahap 12 tahun berturut-turut (~5,2% yield)',
                    'fca_status' => 'Papan Utama — Volatilitas terukur & likuiditas institusional',
                    'three_year_outcome' => '+46,0% total return (apresiasi modal + reinvestasi dividen)',
                    'green_flags' => [
                        'Margin of Safety 28,1% pada saat beli',
                        'Kas bersih lebih besar dari total utang berbunga',
                        'Permintaan produk bersifat inelastis saat resesi',
                    ],
                ],
            ],
        ];

        foreach ($cases as $case) {
            ValuationCase::updateOrCreate(['emiten_symbol' => $case['emiten_symbol']], $case);
        }
    }
}

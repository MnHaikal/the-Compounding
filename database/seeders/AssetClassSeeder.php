<?php

namespace Database\Seeders;

use App\Enums\VolatilityLevel;
use App\Models\AssetClass;
use Illuminate\Database\Seeder;

class AssetClassSeeder extends Seeder
{
    public function run(): void
    {
        $assets = [
            [
                'code' => 'RDPU',
                'name' => 'Reksa Dana Pasar Uang (RDPU)',
                'historical_return_min' => 4.80,
                'historical_return_max' => 5.50,
                'default_benchmark_cagr' => 5.15,
                'volatility_level' => VolatilityLevel::LOW,
                'description' => 'Instrumen likuiditas tinggi yang menempatkan dana pada deposito bank umum KBMI 4 (POJK 12/2021) dan obligasi/SRBI jangka pendek di bawah 1 tahun. Berfungsi sebagai sabuk pengaman dana darurat dan perisai volatilitas.',
                'historical_basis' => 'Rata-rata imbal hasil deposito bank umum KBMI 4 + SRBI/SBI 2006–2026',
            ],
            [
                'code' => 'SBN',
                'name' => 'Surat Berharga Negara (SBN Ritel)',
                'historical_return_min' => 6.00,
                'historical_return_max' => 6.80,
                'default_benchmark_cagr' => 6.40,
                'volatility_level' => VolatilityLevel::LOW,
                'description' => 'Obligasi ritel negara (ORI, SBR, ST, SR) dengan kupon berkala (PPh final 10% sesuai PP 91/2021) dan jaminan pembayaran pokok serta imbal hasil oleh negara melalui APBN. Cocok sebagai jangkar pendapatan tetap dan perlindungan modal.',
                'historical_basis' => 'Rata-rata hasil bersih seri ORI, SBR, SR & ST Kementerian Keuangan RI 2014–2026 (setelah PPh 10%)',
            ],
            [
                'code' => 'GOLD',
                'name' => 'Emas Batangan Logam Mulia',
                'historical_return_min' => 7.50,
                'historical_return_max' => 9.00,
                'default_benchmark_cagr' => 8.25,
                'volatility_level' => VolatilityLevel::MODERATE,
                'description' => 'Aset pelindung daya beli (inflation hedge) terhadap depresiasi mata uang jangka panjang dan guncangan geopolitik, tanpa arus kas kupon/dividen serta perlu memperhitungkan selisih buyback dan PPh 22.',
                'historical_basis' => 'Asumsi moderat jangka panjang berbasis harga emas batangan PT Antam Tbk 2006–2026 (bukan proyeksi reli sesaat)',
            ],
            [
                'code' => 'INDEX_STOCK',
                'name' => 'Reksa Dana Indeks / Saham Blue Chip',
                'historical_return_min' => 10.50,
                'historical_return_max' => 12.50,
                'default_benchmark_cagr' => 11.50,
                'volatility_level' => VolatilityLevel::HIGH,
                'description' => 'Kepemilikan atas kumpulan perusahaan berfundamental kuat dengan rekam jejak arus kas operasional positif dan keunggulan kompetitif (economic moat). Fluktuatif jangka pendek, unggul secara majemuk multi-dekade.',
                'historical_basis' => 'Rata-rata total return historis 20 tahun (2006–2026, termasuk dividen) IHSG & IDX30 — gunakan skenario Konservatif (-2%) untuk batas aman',
            ],
        ];

        foreach ($assets as $asset) {
            AssetClass::updateOrCreate(['code' => $asset['code']], $asset);
        }
    }
}

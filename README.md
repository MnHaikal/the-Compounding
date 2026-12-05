# The Compounding — Behavioral Value-Investing & Financial Longevity Platform

Platform edukasi pasar modal Indonesia dan rekayasa perilaku finansial (*behavioral financial engineering*) berbasis data historis 20 tahun terkurasi secara lokal, dibangun dengan **Laravel 11**, **Tailwind CSS**, **Alpine.js**, dan **Chart.js** tanpa ketergantungan API maupun CDN eksternal.

## Arsitektur & Fitur Utama

1. **Life-Stage & Burden Profiler**: Kalibrasi matriks alokasi aset otomatis berdasarkan usia (17–65 tahun), kapasitas tabungan bulanan, serta beban tanggungan keluarga (Lajang, Menikah dengan Anak, *Sandwich Generation*), lengkap dengan *Catch-Up Mode* untuk usia 40+ dan *POJK Non-Solicitation Guard*.
2. **Compounding Engine & Goal Planner Dua Arah**: Simulasi *Forward DCA* (dengan *Step-Up* 0%–15% dan penyesuaian inflasi riil 3,5% p.a.), *Reverse Goal Calculator*, *Latte Factor Opportunity Cost*, serta *Kompas Kewarasan Investor* (peringatan otomatis untuk target >15% p.a.).
3. **Perisai Anti-FOMO, Lab Valuasi & Detektor Anomali**: Komparasi aset produktif vs. liabilitas konsumtif, kalkulator *Margin of Safety* & *Risk-to-Reward* Benjamin Graham beserta studi kasus BEI (*FCA Trap* vs. *Value Compounder*), dan *Red-Flag Detector* untuk janji imbal hasil tidak wajar (>1%/bulan tanpa risiko).
4. **Ketahanan Multi-Dekade & Mesin Waktu Krisis IHSG**: Simulasi 30–50 tahun *Patient Compounder* vs. *Hasty Trader* (efek akumulasi fee beli 0,15%, fee jual 0,25%, dan *loss aversion*) serta *stress-test* krisis historis IHSG 1998, 2008, dan 2020.
5. **Pustaka Kebijaksanaan, Evaluasi Literasi & Blueprint A4**: Ringkasan interaktif *The Intelligent Investor*, *Essays of Warren Buffett*, dan *The Psychology of Money*, evaluasi dampak *Pre-Test vs. Post-Test*, *Behavioral Self-Contract* digital, *Consistency Habit Tracker*, serta cetak PDF 1-halaman A4.

## Keamanan & Standar Teknis

- **Keamanan Aplikasi**: *Content-Security-Policy* berbasis *per-request cryptographic nonce*, `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, proteksi IDOR via Laravel Policy, validasi ketat Form Request, enkripsi sesi, dan *rate limiting* autentikasi serta penulisan data.
- **Independensi Aset Lokal**: Seluruh aset CSS, JS, Chart.js, Alpine.js, dan font (`Plus Jakarta Sans` & `JetBrains Mono`) dibundel lokal via Vite.

## Menjalankan Proyek Secara Lokal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Untuk pengujian otomatis:

```bash
php artisan test
```

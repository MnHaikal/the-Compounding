@extends('layouts.app')

@section('title', 'Masuk Akun Investor — The Compounding')

@section('content')
<div class="mx-auto max-w-md px-4 py-12 sm:px-6">
    <div class="panel-card p-7 sm:p-8">
        <div class="mb-6">
            <div class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-900">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                Sesi Terenkripsi
            </div>
            <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-ink-950">Masuk ke Ruang Investor</h1>
            <p class="mt-1.5 text-sm text-ink-600">Akses Blueprint Peta Finansial tersimpan dan catat kedisiplinan bulanan Anda.</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-3.5 text-xs text-rose-800">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold text-ink-700 mb-1.5">Alamat Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="input-field" placeholder="nama@perusahaan.com">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-ink-700 mb-1.5">Kata Sandi</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="input-field" placeholder="Masukkan kata sandi">
            </div>

            <div class="flex items-center justify-between pt-0.5">
                <label class="inline-flex items-center gap-2 text-xs text-ink-600 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="rounded border-ink-300 text-brand-700 focus:ring-brand-600">
                    Pertahankan sesi
                </label>
                <a href="{{ route('register') }}" class="text-xs font-semibold text-brand-700 hover:text-brand-800 hover:underline">Daftar akun baru</a>
            </div>

            <button type="submit" class="w-full rounded-xl bg-ink-950 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-brand-800 transition">
                Masuk
            </button>
        </form>

        <div class="mt-7 border-t border-ink-200 pt-5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-ink-500 mb-2.5">Akses Evaluasi Instan</p>
            <form method="POST" action="{{ route('login.demo') }}">
                @csrf
                <button type="submit" class="w-full rounded-xl border border-ink-300 bg-ink-50 px-4 py-2.5 text-xs font-semibold text-ink-900 hover:bg-ink-100 transition">
                    Masuk dengan Akun Demo (Termasuk Riwayat 6 Bulan)
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

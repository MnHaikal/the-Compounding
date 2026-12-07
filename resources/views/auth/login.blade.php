@extends('layouts.app')

@section('title', 'Masuk Investor — The Compounding')

@section('content')
<div class="mx-auto max-w-md px-4 py-12 sm:px-6">
    <div class="wealth-panel p-7 sm:p-8">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E]">Akun Investor Mandiri</p>
            <h1 class="mt-2 font-serif text-3xl font-semibold tracking-tight text-slate-900">Masuk ke Ruang Pribadi</h1>
            <p class="mt-2 text-base text-slate-600">Simpan Peta Finansial Anda dan catat kedisiplinan menabung setiap bulan.</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-3.5 text-sm text-red-800">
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
                <label for="email" class="block text-sm font-medium text-slate-800 mb-1.5">Alamat Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="wealth-input" placeholder="nama@email.com">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-800 mb-1.5">Kata Sandi</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="wealth-input" placeholder="Masukkan kata sandi">
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-[#0F3D3E] focus:ring-[#0F3D3E]">
                    Ingat sesi saya
                </label>
                <a href="{{ route('register') }}" class="text-sm font-medium text-[#0F3D3E] hover:underline">Daftar akun baru</a>
            </div>

            <button type="submit" class="wealth-btn-primary w-full">Masuk</button>
        </form>

        <div class="mt-7 border-t border-slate-200 pt-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2.5">Akses Cepat Evaluasi</p>
            <form method="POST" action="{{ route('login.demo') }}">
                @csrf
                <button type="submit" class="wealth-btn-secondary w-full">
                    Masuk dengan Akun Demo (Termasuk Riwayat 6 Bulan)
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

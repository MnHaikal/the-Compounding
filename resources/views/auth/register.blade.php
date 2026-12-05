@extends('layouts.app')

@section('title', 'Buat Akun Investor — The Compounding')

@section('content')
<div class="mx-auto max-w-md px-4 py-12 sm:px-6">
    <div class="panel-card p-7 sm:p-8">
        <div class="mb-6">
            <div class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-900">
                Pendaftaran Mandiri
            </div>
            <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-ink-950">Buat Akun Investor</h1>
            <p class="mt-1.5 text-sm text-ink-600">Simpan rancangan alokasi aset, kontrak perilaku, dan hasil evaluasi literasi Anda.</p>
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

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-xs font-semibold text-ink-700 mb-1.5">Nama Lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" class="input-field" placeholder="Nama lengkap Anda">
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-ink-700 mb-1.5">Alamat Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="input-field" placeholder="nama@perusahaan.com">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-ink-700 mb-1.5">Kata Sandi</label>
                <input id="password" name="password" type="password" required autocomplete="new-password" class="input-field" placeholder="Minimal 8 karakter (kombinasi huruf & angka)">
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-ink-700 mb-1.5">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="input-field" placeholder="Ulangi kata sandi">
            </div>

            <button type="submit" class="w-full rounded-xl bg-ink-950 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-brand-800 transition">
                Buat Akun &amp; Lanjutkan
            </button>
        </form>

        <p class="mt-5 text-center text-xs text-ink-600">
            Sudah memiliki akun? <a href="{{ route('login') }}" class="font-semibold text-brand-700 hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection

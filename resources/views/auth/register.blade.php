@extends('layouts.app')

@section('title', 'Buat Akun Investor — The Compounding')

@section('content')
<div class="mx-auto max-w-md px-4 py-12 sm:px-6">
    <div class="wealth-panel p-7 sm:p-8">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#0F3D3E]">Pendaftaran Gratis</p>
            <h1 class="mt-2 font-serif text-3xl font-semibold tracking-tight text-slate-900">Buat Akun Investor</h1>
            <p class="mt-2 text-base text-slate-600">Simpan rancangan alokasi aset, komitmen anti-panik, dan catatan setoran bulananmu.</p>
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

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-slate-800 mb-1.5">Nama Lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" class="wealth-input" placeholder="Nama lengkapmu">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-800 mb-1.5">Alamat Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="wealth-input" placeholder="nama@email.com">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-800 mb-1.5">Kata Sandi</label>
                <input id="password" name="password" type="password" required autocomplete="new-password" class="wealth-input" placeholder="Min. 8 karakter (huruf besar, kecil & angka)">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-800 mb-1.5">Ulangi Kata Sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="wealth-input" placeholder="Ketik ulang kata sandi">
            </div>

            <button type="submit" class="wealth-btn-primary w-full">Daftar &amp; Lanjutkan</button>
        </form>

        <p class="mt-5 text-center text-sm text-slate-600">
            Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-[#0F3D3E] hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection

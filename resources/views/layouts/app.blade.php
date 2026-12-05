<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'The Compounding — Panduan Investasi Rasional & Ketahanan Finansial')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#F8FAFC] text-slate-900">
    <header class="no-print sticky top-0 z-40 border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                <svg class="h-7 w-7 text-[#0F3D3E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 20h18" />
                    <path d="M4 17c5 0 8-2.5 11-7 1.8-2.7 3.5-4.4 5-5" />
                    <path d="M16 5h4v4" />
                </svg>
                <span class="font-serif text-xl font-semibold tracking-tight text-slate-900">The Compounding</span>
            </a>

            @if (request()->routeIs('home'))
                <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-6 text-sm font-medium text-slate-600">
                    <a href="#cek-profil" class="hover:text-[#0F3D3E] transition">Cek Profil</a>
                    <a href="#workspace-nav" data-module-link="kalkulator" class="hover:text-[#0F3D3E] transition">Kalkulator Masa Depan</a>
                    <a href="#workspace-nav" data-module-link="antifomo" class="hover:text-[#0F3D3E] transition">Anti-FOMO &amp; Valuasi</a>
                    <a href="#workspace-nav" data-module-link="krisis" class="hover:text-[#0F3D3E] transition">Uji Krisis 30–50 Tahun</a>
                </nav>
            @endif

            <div class="flex items-center gap-2.5">
                @auth
                    <span class="hidden sm:inline-block text-sm font-medium text-slate-700">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="wealth-btn-secondary px-3.5">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="wealth-btn-secondary px-3.5">Masuk</a>
                @endauth

                <a href="{{ route('blueprint.print') }}" class="wealth-btn-primary">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 9V2h12v7" />
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                        <rect width="12" height="8" x="6" y="14" />
                    </svg>
                    <span class="hidden sm:inline">Cetak Peta Finansial</span>
                    <span class="sm:hidden">Cetak</span>
                </a>
            </div>
        </div>
    </header>

    @if (session('status'))
        <div class="no-print border-b border-emerald-200 bg-[#ecfdf5]">
            <div class="mx-auto max-w-7xl px-4 py-3 sm:px-6 lg:px-8 flex items-center gap-2 text-sm font-medium text-[#065f46]">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 6 9 17l-5-5"/></svg>
                <span>{{ session('status') }}</span>
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="no-print border-t border-slate-200 bg-white mt-14">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-center justify-between gap-4 text-xs text-slate-500">
            <p class="max-w-3xl leading-relaxed">
                <strong class="text-slate-800">The Compounding</strong> &mdash; Simulasi edukatif berbasis data historis 20 tahun BEI (Non-Solicitation OJK). Bukan ajakan membeli kode saham tertentu.
            </p>
            <p class="shrink-0 font-medium text-slate-700">Data Terkurasi 2003–2024</p>
        </div>
    </footer>
</body>
</html>

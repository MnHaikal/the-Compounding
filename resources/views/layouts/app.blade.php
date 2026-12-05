<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'The Compounding — Rencana Investasi & Ketahanan Finansial')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#F3F6F5] text-slate-900">
    <header class="no-print sticky top-0 z-40 border-b border-slate-200/80 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#0F3D3E] text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 19h18" />
                        <path d="M4 16c4.5 0 7.5-2.2 10.5-6.5 1.5-2.2 3-3.8 4.5-4.5" />
                        <path d="M15 5h4v4" />
                    </svg>
                </div>
                <span class="font-sans text-lg font-bold tracking-tight text-slate-900">The Compounding</span>
            </a>

            @if (request()->routeIs('home'))
                <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-5 text-sm font-medium text-slate-600">
                    <a href="#workspace-nav" data-module-link="profil" class="hover:text-[#0F3D3E] transition">Cek Profil</a>
                    <a href="#workspace-nav" data-module-link="kalkulator" class="hover:text-[#0F3D3E] transition">Kalkulator</a>
                    <a href="#workspace-nav" data-module-link="antifomo" class="hover:text-[#0F3D3E] transition">Anti-FOMO</a>
                    <a href="#workspace-nav" data-module-link="krisis" class="hover:text-[#0F3D3E] transition">Uji Krisis</a>
                    <a href="#workspace-nav" data-module-link="komitmen" class="hover:text-[#0F3D3E] transition">Cetak &amp; Simpan</a>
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
                    <span class="hidden sm:inline">Cetak A4</span>
                </a>
            </div>
        </div>
    </header>

    @if (session('status'))
        <div class="no-print border-b border-emerald-200 bg-[#ecfdf5]">
            <div class="mx-auto max-w-6xl px-4 py-2.5 sm:px-6 flex items-center gap-2 text-sm font-medium text-[#065f46]">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 6 9 17l-5-5"/></svg>
                <span>{{ session('status') }}</span>
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="no-print border-t border-slate-200 bg-white mt-12">
        <div class="mx-auto max-w-6xl px-4 py-5 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-slate-500">
            <p><strong class="text-slate-800">The Compounding</strong> &bull; Simulasi edukasi berbasis data historis 20 tahun BEI (Non-Solicitation OJK).</p>
            <p class="shrink-0">Bukan saran beli/jual saham tertentu</p>
        </div>
    </footer>
</body>
</html>

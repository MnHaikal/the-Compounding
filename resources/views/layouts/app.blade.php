<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'The Compounding — Behavioral Value-Investing & Financial Longevity')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#f7f8fa] text-ink-900">
    <header class="no-print sticky top-0 z-40 border-b border-ink-200/80 bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-ink-950 text-brand-400 shadow-sm ring-1 ring-ink-900/10 group-hover:bg-brand-950 transition">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 19h18" />
                        <path d="M4 16c4.5 0 7.5-2.2 10-6.2C16 6.6 18 4.8 20 4" />
                        <path d="M16 4h4v4" />
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-bold tracking-tight text-ink-950 text-base">The Compounding</span>
                        <span class="hidden sm:inline-block h-3.5 w-px bg-ink-200"></span>
                        <span class="hidden sm:inline-block text-xs font-medium text-ink-500">Behavioral Wealth Advisory</span>
                    </div>
                    <p class="text-[11px] text-ink-500 sm:hidden">Behavioral Wealth Advisory</p>
                </div>
            </a>

            <div class="flex items-center gap-2.5 sm:gap-3">
                <div class="hidden lg:inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50/80 px-3 py-1 text-[11px] font-semibold text-emerald-900">
                    <svg class="h-3.5 w-3.5 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                    <span>Kepatuhan Non-Solicitation OJK</span>
                </div>

                @auth
                    <div class="flex items-center gap-3">
                        <div class="hidden sm:flex items-center gap-2.5 rounded-xl border border-ink-200 bg-ink-50 px-3 py-1.5">
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-700 text-[11px] font-bold text-white">
                                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <div class="text-left leading-tight">
                                <p class="text-xs font-semibold text-ink-900">{{ auth()->user()->name }}</p>
                                <p class="text-[10px] font-medium text-ink-500">Portofolio Terenkripsi</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-xl border border-ink-300 bg-white px-3.5 py-2 text-xs font-semibold text-ink-700 hover:bg-ink-100 transition">
                                Keluar
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl border border-ink-300 bg-white px-3.5 py-2 text-xs font-semibold text-ink-800 hover:bg-ink-100 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-ink-950 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-brand-800 transition">
                        Buat Akun
                    </a>
                @endauth
            </div>
        </div>
    </header>

    @if (session('status'))
        <div class="no-print border-b border-emerald-200 bg-emerald-50/90">
            <div class="mx-auto max-w-7xl px-4 py-2.5 sm:px-6 lg:px-8 flex items-center gap-2 text-xs sm:text-sm font-medium text-emerald-950">
                <svg class="h-4 w-4 shrink-0 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
                <span>{{ session('status') }}</span>
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="no-print border-t border-ink-200 bg-white mt-14">
        <div class="mx-auto max-w-7xl px-4 py-7 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="max-w-3xl space-y-1">
                    <p class="text-xs font-bold tracking-tight text-ink-900">The Compounding &mdash; Kalibrasi Keputusan Investasi &amp; Ketahanan Finansial</p>
                    <p class="text-xs text-ink-500 leading-relaxed">
                        Prinsip Non-Solicitation OJK: Seluruh proyeksi matematis didasarkan pada kurasi data historis pasar modal Indonesia selama 20 tahun terakhir. Platform ini bersifat edukatif independen dan tidak bertindak sebagai penasihat investasi berbayar maupun perantara pedagang efek.
                    </p>
                </div>
                <div class="text-xs text-ink-500 md:text-right shrink-0 space-y-0.5">
                    <p class="font-semibold text-ink-800">Edisi Pasar Modal Indonesia (BEI)</p>
                    <p>Arsitektur Lokal Independen &bull; Keamanan Terverifikasi</p>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>

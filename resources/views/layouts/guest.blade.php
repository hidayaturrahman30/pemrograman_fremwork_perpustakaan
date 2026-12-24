<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#101114">

        <title>{{ config('app.name', 'SIMPUS') }} — Sistem Perpustakaan</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased">
        <div class="min-h-screen lg:grid lg:grid-cols-[1.05fr_1fr]">

            <!-- Panel brand -->
            <aside class="simpus-hero simpus-grid-bg hidden min-h-screen flex-col justify-between p-12 lg:flex">
                <div class="absolute -left-24 top-1/3 h-80 w-80 rounded-full border-[45px] border-white/5"></div>
                <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full border-[35px] border-aqua-400/10"></div>

                <a href="/" class="relative z-10 inline-flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-600 text-lg font-black text-white shadow-glow">S</span>
                    <span class="text-2xl font-black italic uppercase tracking-tighter text-white">SIM<span class="text-red-500">PUS</span></span>
                </a>

                <div class="relative z-10 max-w-lg">
                    <div class="mb-6 h-1 w-14 rounded-full bg-red-600"></div>
                    <p class="simpus-eyebrow-light">Sistem Informasi Manajemen Perpustakaan</p>
                    <h1 class="mt-4 text-4xl font-black uppercase leading-tight tracking-tight text-white xl:text-5xl">
                        Perpustakaan <span class="text-red-500">lebih tertata</span>, pengetahuan lebih dekat.
                    </h1>
                    <p class="mt-5 text-sm leading-relaxed text-slate-300">
                        Kelola katalog buku, keanggotaan, dan sirkulasi peminjaman dalam satu ruang kerja yang modern dan mudah digunakan.
                    </p>

                    <div class="mt-10 grid grid-cols-3 gap-4 border-t border-white/10 pt-8">
                        <div>
                            <p class="text-2xl font-black text-white">📚</p>
                            <p class="mt-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">Katalog</p>
                        </div>
                        <div>
                            <p class="text-2xl font-black text-white">🔄</p>
                            <p class="mt-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">Sirkulasi</p>
                        </div>
                        <div>
                            <p class="text-2xl font-black text-white">📊</p>
                            <p class="mt-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">Statistik</p>
                        </div>
                    </div>
                </div>

                <p class="relative z-10 text-xs text-slate-500">© {{ date('Y') }} SIMPUS. Seluruh hak dilindungi.</p>
            </aside>

            <!-- Panel form -->
            <main class="flex min-h-screen items-center justify-center px-5 py-10 sm:px-10">
                <div class="w-full max-w-md">
                    <div class="mb-8 flex items-center gap-3 lg:hidden">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-600 text-lg font-black text-white">S</span>
                        <span class="text-2xl font-black italic uppercase tracking-tighter text-slate-900">SIM<span class="text-red-600">PUS</span></span>
                    </div>

                    <div class="simpus-card p-7 shadow-card sm:p-9">
                        {{ $slot }}
                    </div>

                    <p class="mt-6 text-center text-xs text-slate-400">
                        Butuh bantuan? Hubungi petugas perpustakaan.
                    </p>
                </div>
            </main>
        </div>
    </body>
</html>

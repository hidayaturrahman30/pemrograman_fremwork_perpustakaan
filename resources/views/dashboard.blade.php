<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-black uppercase tracking-[.2em] text-red-600">SIMPUS / BERANDA</p>
            <h2 class="mt-1 text-2xl font-black text-slate-900">
                Halo, {{ Auth::user()->name }} 👋
            </h2>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-slate-950 px-8 py-12 text-white shadow-2xl sm:px-12">
                <div class="absolute -right-20 -top-24 h-72 w-72 rounded-full border-[40px] border-white/5"></div>
                <div class="absolute -bottom-32 right-40 h-64 w-64 rounded-full border-[30px] border-cyan-400/10"></div>

                <div class="relative z-10 max-w-2xl">
                    <p class="text-xs font-black uppercase tracking-[.3em] text-cyan-400">Sistem Informasi Manajemen Perpustakaan</p>
                    <h3 class="mt-4 text-3xl font-black uppercase leading-tight sm:text-4xl">
                        Selamat datang di <span class="text-red-500">SIMPUS</span>
                    </h3>
                    <p class="mt-4 text-sm leading-relaxed text-slate-300 sm:text-base">
                        satu tempat untuk mengelola katalog buku, anggota, dan sirkulasi peminjaman perpustakaan.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        @if (Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="simpus-btn simpus-btn-primary">Buka Dashboard Admin</a>
                            <a href="{{ route('admin.books.index') }}" class="simpus-btn simpus-btn-ghost">Kelola Koleksi Buku</a>
                        @else
                            <a href="{{ route('member.catalog') }}" class="simpus-btn simpus-btn-primary">Jelajahi Katalog Buku</a>
                            <a href="{{ route('member.history') }}" class="simpus-btn simpus-btn-ghost">Lihat Riwayat Pinjam</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="simpus-eyebrow">SIMPUS / Overview</p>
                <h2 class="simpus-title mt-1">Dashboard Admin</h2>
                <p class="simpus-subtitle">Sistem Informasi Manajemen Perpustakaan</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.books.create') }}" class="simpus-btn simpus-btn-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14M5 12h14" /></svg>
                    Tambah Buku
                </a>
                <a href="{{ route('admin.loans.index') }}" class="simpus-btn simpus-btn-dark">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 12 3l9 4.5-9 4.5-9-4.5Zm0 0v9l9 4.5 9-4.5v-9M12 12v9" /></svg>
                    Catat Pinjaman
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            <!-- Hero -->
            <section class="simpus-hero simpus-grid-bg p-8 sm:p-10">
                <div class="absolute -right-24 -top-32 h-80 w-80 rounded-full border-[45px] border-white/5"></div>
                <div class="absolute -bottom-40 right-56 h-72 w-72 rounded-full border-[35px] border-aqua-400/10"></div>

                <div class="relative z-10 max-w-2xl">
                    <div class="flex items-center gap-3">
                        <span class="h-1 w-10 rounded-full bg-red-600"></span>
                        <span class="simpus-eyebrow-light">Library Management System</span>
                    </div>

                    <h1 class="mt-5 text-3xl font-black uppercase leading-tight tracking-tight text-white sm:text-5xl">
                        Selamat datang,<br><span class="text-red-500">Admin!</span>
                    </h1>

                    <p class="mt-4 max-w-xl text-sm leading-relaxed text-slate-300 sm:text-base">
                        Kelola koleksi buku, anggota, dan aktivitas peminjaman perpustakaan dengan mudah melalui satu dashboard.
                    </p>

                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ route('admin.books.index') }}" class="simpus-btn simpus-btn-primary">
                            Lihat Koleksi Buku
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8-8 8" /></svg>
                        </a>
                        <a href="{{ route('admin.loans.index') }}" class="simpus-btn border border-white/25 text-white hover:border-white hover:bg-white hover:text-slate-900">
                            Kelola Peminjaman
                        </a>
                    </div>

                    <div class="mt-9 flex gap-2">
                        <span class="h-1 w-12 rounded bg-red-600"></span>
                        <span class="h-1 w-6 rounded bg-aqua-400"></span>
                        <span class="h-1 w-3 rounded bg-white/70"></span>
                    </div>
                </div>

                <span class="pointer-events-none absolute right-10 top-6 hidden text-[10rem] font-black italic leading-none text-white/5 lg:block">S</span>
            </section>

            <!-- Ringkasan -->
            <section>
                <div class="mb-5 flex items-end justify-between">
                    <div>
                        <div class="mb-3 h-1 w-11 rounded-full bg-red-600"></div>
                        <h3 class="simpus-title">Ringkasan Statistik</h3>
                        <p class="simpus-subtitle">Informasi terkini aktivitas perpustakaan.</p>
                    </div>
                    <span class="hidden text-[11px] font-black tracking-widest text-slate-400 sm:block">SIMPUS / STATISTICS</span>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
                    @php
                        $stats = [
                            ['label' => 'Total Judul Buku', 'value' => $totalBooks ?? 0, 'note' => ($totalCategories ?? 0) . ' kategori bidang', 'accent' => 'border-t-red-600', 'icon_bg' => 'bg-red-50', 'icon_color' => 'text-red-600', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
                            ['label' => 'Stok Eksemplar', 'value' => $totalStock ?? 0, 'note' => 'Siap dipinjam di rak', 'accent' => 'border-t-aqua-400', 'icon_bg' => 'bg-cyan-50', 'icon_color' => 'text-cyan-600', 'icon' => 'M20 7l-8-4-8 4m16 0-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                            ['label' => 'Total Anggota', 'value' => $totalMembers ?? 0, 'note' => 'Akun anggota terdaftar', 'accent' => 'border-t-emerald-500', 'icon_bg' => 'bg-emerald-50', 'icon_color' => 'text-emerald-600', 'icon' => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z'],
                            ['label' => 'Sedang Dipinjam', 'value' => $activeLoans ?? 0, 'note' => 'Transaksi sirkulasi berjalan', 'accent' => 'border-t-amber-500', 'icon_bg' => 'bg-amber-50', 'icon_color' => 'text-amber-600', 'icon' => 'M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25'],
                            ['label' => 'Melewati Jatuh Tempo', 'value' => $overdueLoans ?? 0, 'note' => ($overdueLoans ?? 0) > 0 ? 'Perlu segera ditagih' : 'Aman, tidak ada keterlambatan', 'accent' => 'border-t-red-600', 'icon_bg' => 'bg-red-50', 'icon_color' => 'text-red-600', 'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                        ];
                    @endphp

                    @foreach ($stats as $stat)
                        <article class="simpus-card simpus-card-hover relative overflow-hidden border-t-4 {{ $stat['accent'] }} p-6">
                            <div class="flex items-center justify-between">
                                <span class="flex h-12 w-12 items-center justify-center rounded-xl {{ $stat['icon_bg'] }}">
                                    <svg class="h-6 w-6 {{ $stat['icon_color'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}" />
                                    </svg>
                                </span>
                                <span class="text-[10px] font-black tracking-widest text-slate-400">0{{ $loop->iteration }}</span>
                            </div>

                            <p class="mt-6 text-sm font-semibold text-slate-500">{{ $stat['label'] }}</p>
                            <p class="mt-1 text-4xl font-black tracking-tight text-slate-900">{{ $stat['value'] }}</p>
                            <p class="mt-3 text-xs {{ $loop->last && $stat['value'] > 0 ? 'font-bold text-red-600' : 'text-slate-400' }}">{{ $stat['note'] }}</p>
                        </article>
                    @endforeach
                </div>
            </section>

            <!-- Akses cepat -->
            <section class="simpus-card p-6 sm:p-8">
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <div class="mb-3 h-1 w-11 rounded-full bg-red-600"></div>
                        <h3 class="text-lg font-black uppercase tracking-tight text-slate-900">Akses Cepat Modul Manajemen</h3>
                    </div>
                    <span class="text-2xl">⚡</span>
                </div>

                <div class="grid gap-4 md:grid-cols-3">
                    @php
                        $menus = [
                            ['route' => route('admin.categories.index'), 'title' => 'Kelola Kategori Buku', 'desc' => 'Tambah, ubah, dan hapus klasifikasi buku.', 'bg' => 'bg-slate-950', 'bar' => 'bg-aqua-400', 'icon' => 'M3 7v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-6l-2-3H5a2 2 0 0 0-2 2Z'],
                            ['route' => route('admin.books.index'), 'title' => 'Kelola Katalog Buku', 'desc' => 'Manajemen stok, ISBN, dan sampul buku.', 'bg' => 'bg-red-600', 'bar' => 'bg-red-600', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
                            ['route' => route('admin.loans.index'), 'title' => 'Sirkulasi Pinjam & Kembali', 'desc' => 'Pencatatan peminjaman, pengembalian, & denda.', 'bg' => 'bg-cyan-500', 'bar' => 'bg-cyan-500', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z'],
                        ];
                    @endphp

                    @foreach ($menus as $menu)
                        <a href="{{ $menu['route'] }}" class="group rounded-xl border border-slate-200 bg-slate-50 p-5 transition-all duration-300 hover:-translate-y-1 hover:border-red-300 hover:bg-white hover:shadow-card">
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl {{ $menu['bg'] }} text-white">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $menu['icon'] }}" />
                                </svg>
                            </span>
                            <h4 class="mt-4 font-black text-slate-900 group-hover:text-red-600">{{ $menu['title'] }} <span class="transition group-hover:translate-x-1">→</span></h4>
                            <p class="mt-2 text-xs text-slate-500">{{ $menu['desc'] }}</p>
                            <span class="mt-4 block h-1 w-10 rounded-full {{ $menu['bar'] }}"></span>
                        </a>
                    @endforeach
                </div>
            </section>

            <!-- Transaksi terbaru -->
            <section class="simpus-card overflow-hidden">
                <div class="flex flex-col gap-3 border-b border-slate-200 p-6 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="mb-3 h-1 w-11 rounded-full bg-red-600"></div>
                        <h3 class="text-lg font-black uppercase tracking-tight text-slate-900">5 Transaksi Sirkulasi Terbaru</h3>
                    </div>
                    <a href="{{ route('admin.loans.index') }}" class="text-sm font-bold text-red-600 transition hover:text-slate-900">Lihat Semua Transaksi →</a>
                </div>

                <div class="simpus-table-wrap">
                    <table class="simpus-table">
                        <thead class="simpus-thead">
                            <tr>
                                <th class="simpus-th">Peminjam</th>
                                <th class="simpus-th">Judul Buku</th>
                                <th class="simpus-th">Tgl Pinjam</th>
                                <th class="simpus-th">Jatuh Tempo</th>
                                <th class="simpus-th">Status</th>
                                <th class="simpus-th">Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentLoans ?? [] as $loan)
                                <tr class="simpus-row">
                                    <td class="simpus-td font-bold text-slate-900">{{ $loan->user->name ?? '-' }}</td>
                                    <td class="simpus-td text-slate-600">{{ $loan->book->title ?? '-' }}</td>
                                    <td class="simpus-td whitespace-nowrap text-slate-600">{{ $loan->loan_date?->format('d/m/Y') }}</td>
                                    <td class="simpus-td whitespace-nowrap text-slate-600">{{ $loan->due_date?->format('d/m/Y') }}</td>
                                    <td class="simpus-td whitespace-nowrap">
                                        @if ($loan->status === 'dipinjam' && $loan->due_date?->lt(today()))
                                            <span class="simpus-badge simpus-badge-red">Terlambat</span>
                                        @elseif ($loan->status === 'dipinjam')
                                            <span class="simpus-badge simpus-badge-amber">Dipinjam</span>
                                        @elseif ($loan->status === 'terlambat')
                                            <span class="simpus-badge simpus-badge-red">Kembali Terlambat</span>
                                        @else
                                            <span class="simpus-badge simpus-badge-green">Dikembalikan</span>
                                        @endif
                                    </td>
                                    <td class="simpus-td font-bold text-slate-900">Rp {{ number_format($loan->fine, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-14 text-center">
                                        <span class="text-4xl">📭</span>
                                        <p class="mt-3 font-bold text-slate-800">Belum ada data transaksi peminjaman.</p>
                                        <p class="mt-1 text-xs text-slate-400">Transaksi terbaru akan muncul di sini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-200 bg-slate-50 px-6 py-4">
                    <p class="text-xs text-slate-500">Menampilkan maksimal 5 transaksi peminjaman terbaru.</p>
                </div>
            </section>

            <!-- Catatan -->
            <div class="relative overflow-hidden rounded-2xl bg-slate-950 p-6 shadow-lg">
                <span class="absolute inset-y-0 left-0 w-1.5 bg-red-600"></span>
                <div class="flex items-center gap-4">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/10 text-2xl">💡</span>
                    <div>
                        <h4 class="font-black text-white">Informasi Dashboard</h4>
                        <p class="mt-1 text-sm text-slate-400">Seluruh statistik ditampilkan berdasarkan data terbaru dari database perpustakaan.</p>
                    </div>
                </div>
                <span class="absolute bottom-0 right-0 h-1 w-32 bg-aqua-400"></span>
            </div>

        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="simpus-eyebrow">SIMPUS / Katalog / Detail</p>
                <h2 class="simpus-title mt-1">Detail Buku</h2>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.books.index') }}" class="simpus-btn simpus-btn-ghost">← Kembali ke daftar</a>
                <a href="{{ route('admin.books.edit', $book) }}" class="simpus-btn simpus-btn-dark">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" /></svg>
                    Edit Buku
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="simpus-card overflow-hidden">
                <div class="grid gap-0 lg:grid-cols-[360px_1fr]">

                    <!-- Cover -->
                    <div class="border-b border-slate-200 bg-slate-50 p-6 sm:p-8 lg:border-b-0 lg:border-r">
                        <div class="mx-auto max-w-[280px]">
                            <div class="overflow-hidden rounded-2xl bg-white shadow-card ring-1 ring-slate-200">
                                @if ($book->cover)
                                    <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover {{ $book->title }}"
                                        class="aspect-[3/4] w-full object-cover">
                                @else
                                    <div class="flex aspect-[3/4] w-full flex-col items-center justify-center bg-slate-100 text-slate-400">
                                        <svg class="h-14 w-14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        <span class="mt-3 text-xs font-bold uppercase tracking-wider">Tidak ada cover</span>
                                    </div>
                                @endif
                            </div>

                            <div class="mt-5 flex items-center justify-between rounded-xl border {{ $book->stock > 0 ? 'border-emerald-200 bg-emerald-50' : 'border-red-200 bg-red-50' }} px-4 py-3">
                                <div>
                                    <p class="text-[10px] font-black uppercase tracking-widest {{ $book->stock > 0 ? 'text-emerald-600' : 'text-red-500' }}">Ketersediaan</p>
                                    <p class="mt-0.5 text-sm font-black {{ $book->stock > 0 ? 'text-emerald-700' : 'text-red-700' }}">
                                        {{ $book->stock > 0 ? 'Tersedia untuk dipinjam' : 'Stok habis' }}
                                    </p>
                                </div>
                                <span class="rounded-lg {{ $book->stock > 0 ? 'bg-emerald-600 text-white' : 'bg-red-600 text-white' }} px-3 py-1.5 text-xs font-black">
                                    {{ $book->stock }} eks.
                                </span>
                            </div>

                            <p class="mt-4 text-center text-[11px] text-slate-400">Terakhir diperbarui {{ $book->updated_at?->format('d M Y, H:i') }}</p>
                        </div>
                    </div>

                    <!-- Detail -->
                    <div class="p-6 sm:p-8 lg:p-10">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="simpus-badge simpus-badge-slate">{{ $book->category->name }}</span>
                            <span class="text-xs font-semibold text-slate-400">ISBN {{ $book->isbn }}</span>
                        </div>

                        <h1 class="mt-4 text-3xl font-black leading-tight tracking-tight text-slate-900 sm:text-4xl">
                            {{ $book->title }}
                        </h1>

                        <p class="mt-3 text-base text-slate-600">
                            oleh <span class="font-bold text-slate-900">{{ $book->author }}</span>
                        </p>

                        <div class="mt-6 h-px bg-slate-200"></div>

                        <dl class="mt-6 grid gap-x-8 gap-y-5 sm:grid-cols-2">
                            <div>
                                <dt class="text-[11px] font-black uppercase tracking-widest text-slate-400">Penulis</dt>
                                <dd class="mt-1.5 text-sm font-bold text-slate-900">{{ $book->author }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-black uppercase tracking-widest text-slate-400">Penerbit</dt>
                                <dd class="mt-1.5 text-sm font-bold text-slate-900">{{ $book->publisher }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-black uppercase tracking-widest text-slate-400">Tahun Terbit</dt>
                                <dd class="mt-1.5 text-sm font-bold text-slate-900">{{ $book->year }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-black uppercase tracking-widest text-slate-400">Kategori</dt>
                                <dd class="mt-1.5 text-sm font-bold text-slate-900">{{ $book->category->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-black uppercase tracking-widest text-slate-400">ISBN</dt>
                                <dd class="mt-1.5 font-mono text-sm font-bold text-slate-900">{{ $book->isbn }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-black uppercase tracking-widest text-slate-400">Stok</dt>
                                <dd class="mt-1.5 text-sm font-bold {{ $book->stock > 0 ? 'text-emerald-700' : 'text-red-600' }}">
                                    {{ $book->stock }} eksemplar
                                </dd>
                            </div>
                        </dl>

                        <div class="mt-8">
                            <div class="flex items-center gap-3">
                                <span class="h-5 w-1 rounded-full bg-red-600"></span>
                                <h2 class="text-sm font-black uppercase tracking-widest text-slate-900">Sinopsis / Deskripsi</h2>
                            </div>
                            <div class="mt-4 rounded-2xl bg-slate-50 px-5 py-5 ring-1 ring-slate-100">
                                <p class="whitespace-pre-line text-sm leading-7 text-slate-600">{{ $book->description ?: 'Belum ada sinopsis untuk buku ini.' }}</p>
                            </div>
                        </div>

                        <div class="mt-8 flex flex-wrap gap-3 border-t border-slate-200 pt-6">
                            <a href="{{ route('admin.books.edit', $book) }}" class="simpus-btn simpus-btn-primary">Edit Buku</a>
                            <a href="{{ route('admin.loans.index') }}" class="simpus-btn simpus-btn-dark">Ke Sirkulasi Pinjaman</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

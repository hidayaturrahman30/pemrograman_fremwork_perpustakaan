<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="simpus-eyebrow">SIMPUS / Katalog Anggota</p>
            <h2 class="simpus-title mt-1">Jelajahi Koleksi Perpustakaan</h2>
            <p class="simpus-subtitle">Temukan buku favoritmu dari koleksi kami.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            <!-- Hero katalog -->
            <section class="simpus-hero simpus-grid-bg p-8 sm:p-10">
                <div class="absolute -right-20 -top-24 h-72 w-72 rounded-full border-[40px] border-white/5"></div>
                <div class="relative z-10 max-w-xl">
                    <p class="simpus-eyebrow-light">Katalog Buku</p>
                    <h3 class="mt-3 text-3xl font-black uppercase leading-tight text-white sm:text-4xl">
                        Perpustakaan <span class="text-red-500">digital</span> untuk semua.
                    </h3>
                    <p class="mt-3 text-sm text-slate-300">Cari berdasarkan judul atau penulis, lalu lihat ketersediaan buku secara langsung.</p>
                </div>
            </section>

            <!-- Filter -->
            <form action="{{ route('member.catalog') }}" method="GET" class="simpus-card flex flex-col gap-3 p-4 sm:flex-row sm:items-center">
                <div class="relative flex-1">
                    <svg class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 5.25 5.25a7.5 7.5 0 0 0 11.4 11.4Z" /></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau penulis buku..." class="simpus-input pl-10">
                </div>
                <select name="category" class="simpus-input sm:w-56">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="simpus-btn simpus-btn-primary">Cari Buku</button>
            </form>

            <!-- Grid buku -->
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($books as $book)
                    <article class="simpus-card simpus-card-hover group flex flex-col overflow-hidden">
                        <div class="relative h-52 overflow-hidden bg-slate-100">
                            @if ($book->cover)
                                <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover {{ $book->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            @else
                                <div class="flex h-full items-center justify-center">
                                    <svg class="h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                                </div>
                            @endif
                            <span class="absolute left-3 top-3 rounded-md bg-slate-950/85 px-2 py-1 text-[10px] font-black uppercase tracking-wider text-white">{{ $book->category->name }}</span>
                        </div>

                        <div class="flex flex-1 flex-col p-5">
                            <h3 class="line-clamp-2 font-black leading-snug text-slate-900">{{ $book->title }}</h3>
                            <p class="mt-1 text-xs text-slate-500">{{ $book->author }} · {{ $book->year }}</p>

                            <div class="mt-auto flex items-center justify-between gap-2 pt-5">
                                <span class="simpus-badge {{ $book->stock > 0 ? 'simpus-badge-green' : 'simpus-badge-red' }}">
                                    {{ $book->stock > 0 ? 'Tersedia (' . $book->stock . ')' : 'Stok Habis' }}
                                </span>
                                <a href="{{ route('member.catalog.show', $book) }}" class="text-xs font-black text-red-600 transition hover:text-slate-900">Detail →</a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="simpus-card col-span-full px-6 py-16 text-center">
                        <span class="text-4xl">🔍</span>
                        <p class="mt-3 font-bold text-slate-800">Tidak ada buku yang sesuai dengan pencarian.</p>
                        <p class="mt-1 text-xs text-slate-400">Coba kata kunci atau kategori lain.</p>
                    </div>
                @endforelse
            </div>

            {{ $books->links('components.pagination') }}
        </div>
    </div>
</x-app-layout>

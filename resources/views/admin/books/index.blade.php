<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="simpus-eyebrow">SIMPUS / Katalog</p>
                <h2 class="simpus-title mt-1">Koleksi Buku</h2>
                <p class="simpus-subtitle">Kelola seluruh judul dan stok buku perpustakaan.</p>
            </div>
            <a href="{{ route('admin.books.create') }}" class="simpus-btn simpus-btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14M5 12h14" /></svg>
                Tambah Buku
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-alert />

            <!-- Pencarian -->
            <form method="GET" action="{{ route('admin.books.index') }}" class="simpus-card mb-6 flex flex-col gap-3 p-4 sm:flex-row sm:items-center">
                <div class="relative flex-1">
                    <svg class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 5.25 5.25a7.5 7.5 0 0 0 11.4 11.4Z" /></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, penulis, atau ISBN..." class="simpus-input pl-10">
                </div>
                <button type="submit" class="simpus-btn simpus-btn-dark">Cari</button>
                @if (request('search'))
                    <a href="{{ route('admin.books.index') }}" class="simpus-btn simpus-btn-ghost">Reset</a>
                @endif
            </form>

            <section class="simpus-card overflow-hidden">
                <div class="simpus-table-wrap">
                    <table class="simpus-table">
                        <thead class="simpus-thead">
                            <tr>
                                <th class="simpus-th">Cover</th>
                                <th class="simpus-th">Judul / Penulis</th>
                                <th class="simpus-th">Kategori</th>
                                <th class="simpus-th">ISBN</th>
                                <th class="simpus-th">Stok</th>
                                <th class="simpus-th text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($books as $book)
                                <tr class="simpus-row">
                                    <td class="simpus-td">
                                        @if ($book->cover)
                                            <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover {{ $book->title }}" class="h-16 w-12 rounded-lg object-cover shadow-sm">
                                        @else
                                            <span class="flex h-16 w-12 items-center justify-center rounded-lg bg-slate-100 text-[10px] font-bold text-slate-400">NO COVER</span>
                                        @endif
                                    </td>
                                    <td class="simpus-td">
                                        <p class="font-bold text-slate-900">{{ $book->title }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $book->author }} · {{ $book->year }}</p>
                                    </td>
                                    <td class="simpus-td">
                                        <span class="simpus-badge simpus-badge-slate">{{ $book->category->name }}</span>
                                    </td>
                                    <td class="simpus-td font-mono text-xs text-slate-500">{{ $book->isbn }}</td>
                                    <td class="simpus-td">
                                        <span class="simpus-badge {{ $book->stock > 0 ? 'simpus-badge-green' : 'simpus-badge-red' }}">{{ $book->stock }} eksemplar</span>
                                    </td>
                                    <td class="simpus-td">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.books.show', $book) }}" class="simpus-btn simpus-btn-sm simpus-btn-ghost">Detail</a>
                                            <a href="{{ route('admin.books.edit', $book) }}" class="simpus-btn simpus-btn-sm simpus-btn-dark">Edit</a>
                                            <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Hapus buku ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="simpus-btn simpus-btn-sm simpus-btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <span class="text-4xl">📚</span>
                                        <p class="mt-3 font-bold text-slate-800">Belum ada buku yang ditampilkan.</p>
                                        <p class="mt-1 text-xs text-slate-400">Tambah buku baru atau ubah kata kunci pencarian.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-100 px-6 py-4">
                    {{ $books->links('components.pagination') }}
                </div>
            </section>
        </div>
    </div>
</x-app-layout>

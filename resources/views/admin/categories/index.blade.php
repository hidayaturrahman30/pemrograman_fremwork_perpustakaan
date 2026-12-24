<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="simpus-eyebrow">SIMPUS / Manajemen</p>
                <h2 class="simpus-title mt-1">Kategori Buku</h2>
                <p class="simpus-subtitle">Kelola klasifikasi koleksi perpustakaan.</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="simpus-btn simpus-btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14M5 12h14" /></svg>
                Tambah Kategori
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-alert />

            <section class="simpus-card overflow-hidden">
                <div class="simpus-table-wrap">
                    <table class="simpus-table">
                        <thead class="simpus-thead">
                            <tr>
                                <th class="simpus-th">Nama Kategori</th>
                                <th class="simpus-th">Slug</th>
                                <th class="simpus-th">Jumlah Buku</th>
                                <th class="simpus-th text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $cat)
                                <tr class="simpus-row">
                                    <td class="simpus-td font-bold text-slate-900">{{ $cat->name }}</td>
                                    <td class="simpus-td font-mono text-xs text-slate-500">{{ $cat->slug }}</td>
                                    <td class="simpus-td">
                                        <span class="simpus-badge simpus-badge-slate">{{ $cat->books_count }} buku</span>
                                    </td>
                                    <td class="simpus-td">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.categories.edit', $cat) }}" class="simpus-btn simpus-btn-sm simpus-btn-dark">Edit</a>
                                            <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="simpus-btn simpus-btn-sm simpus-btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-16 text-center">
                                        <span class="text-4xl">🗂️</span>
                                        <p class="mt-3 font-bold text-slate-800">Belum ada kategori.</p>
                                        <p class="mt-1 text-xs text-slate-400">Tambahkan kategori pertama untuk mengelompokkan buku.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-100 px-6 py-4">
                    {{ $categories->links('components.pagination') }}
                </div>
            </section>
        </div>
    </div>
</x-app-layout>

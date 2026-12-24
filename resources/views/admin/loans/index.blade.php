<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="simpus-eyebrow">SIMPUS / Sirkulasi</p>
            <h2 class="simpus-title mt-1">Peminjaman & Pengembalian</h2>
            <p class="simpus-subtitle">Catat transaksi baru dan pantau status pengembalian buku.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-alert />

            <!-- Form peminjaman -->
            <section class="simpus-card overflow-hidden">
                <div class="flex items-center gap-3 border-b border-slate-200 bg-slate-50 px-6 py-5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-600 text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
                    </span>
                    <div>
                        <h3 class="font-black text-slate-900">Catat Peminjaman Baru</h3>
                        <p class="text-xs text-slate-500">Pilih anggota dan buku yang tersedia.</p>
                    </div>
                </div>

                <form action="{{ route('admin.loans.store') }}" method="POST" class="grid gap-5 p-6 sm:p-8 md:grid-cols-[1fr_1fr_auto] md:items-end">
                    @csrf
                    <div>
                        <label for="user_id" class="simpus-label">Anggota *</label>
                        <select id="user_id" name="user_id" required class="simpus-input">
                            <option value="">Pilih Anggota</option>
                            @foreach ($members as $m)
                                <option value="{{ $m->id }}" @selected(old('user_id') == $m->id)>{{ $m->name }} ({{ $m->member_code ?: 'Tanpa kode' }})</option>
                            @endforeach
                        </select>
                        @error('user_id') <span class="simpus-error">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="book_id" class="simpus-label">Buku Tersedia *</label>
                        <select id="book_id" name="book_id" required class="simpus-input">
                            <option value="">Pilih Buku</option>
                            @foreach ($books as $b)
                                <option value="{{ $b->id }}" @selected(old('book_id') == $b->id)>{{ $b->title }} (Stok: {{ $b->stock }})</option>
                            @endforeach
                        </select>
                        @error('book_id') <span class="simpus-error">{{ $message }}</span> @enderror
                    </div>
                    <button type="submit" class="simpus-btn simpus-btn-primary md:mb-0 md:h-[46px]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14M5 12h14" /></svg>
                        Proses Peminjaman
                    </button>
                </form>
            </section>

            <!-- Riwayat -->
            <section class="simpus-card overflow-hidden">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="font-black text-slate-900">Riwayat Sirkulasi</h3>
                    <p class="text-xs text-slate-500">Seluruh transaksi peminjaman dan pengembalian.</p>
                </div>

                <div class="simpus-table-wrap">
                    <table class="simpus-table">
                        <thead class="simpus-thead">
                            <tr>
                                <th class="simpus-th">Anggota</th>
                                <th class="simpus-th">Buku</th>
                                <th class="simpus-th">Pinjam / Batas</th>
                                <th class="simpus-th">Status</th>
                                <th class="simpus-th">Denda</th>
                                <th class="simpus-th text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($loans as $loan)
                                <tr class="simpus-row">
                                    <td class="simpus-td">
                                        <p class="font-bold text-slate-900">{{ $loan->user->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $loan->user->member_code }}</p>
                                    </td>
                                    <td class="simpus-td font-semibold text-slate-700">{{ $loan->book->title }}</td>
                                    <td class="simpus-td whitespace-nowrap text-xs text-slate-500">
                                        {{ $loan->loan_date?->format('d/m/Y') }}
                                        <span class="mx-1 text-slate-300">→</span>
                                        <span class="font-bold text-slate-700">{{ $loan->due_date?->format('d/m/Y') }}</span>
                                    </td>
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
                                    <td class="simpus-td font-bold text-slate-900">{{ $loan->fine > 0 ? 'Rp ' . number_format($loan->fine, 0, ',', '.') : '-' }}</td>
                                    <td class="simpus-td text-right">
                                        @if ($loan->status === 'dipinjam')
                                            <form action="{{ route('admin.loans.return', $loan) }}" method="POST" onsubmit="return confirm('Proses pengembalian buku ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="simpus-btn simpus-btn-sm simpus-btn-primary">Kembalikan</button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-400">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <span class="text-4xl">📋</span>
                                        <p class="mt-3 font-bold text-slate-800">Belum ada catatan transaksi.</p>
                                        <p class="mt-1 text-xs text-slate-400">Peminjaman baru akan muncul di sini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-100 px-6 py-4">
                    {{ $loans->links('components.pagination') }}
                </div>
            </section>
        </div>
    </div>
</x-app-layout>

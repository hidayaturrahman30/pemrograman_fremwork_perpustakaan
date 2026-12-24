<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="simpus-eyebrow">SIMPUS / Anggota</p>
            <h2 class="simpus-title mt-1">Riwayat Peminjaman Saya</h2>
            <p class="simpus-subtitle">Pantau buku yang sedang dipinjam dan denda yang muncul.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <section class="simpus-card overflow-hidden">
                <div class="simpus-table-wrap">
                    <table class="simpus-table">
                        <thead class="simpus-thead">
                            <tr>
                                <th class="simpus-th">Buku</th>
                                <th class="simpus-th">Tgl Pinjam</th>
                                <th class="simpus-th">Batas Kembali</th>
                                <th class="simpus-th">Tgl Kembali</th>
                                <th class="simpus-th">Status</th>
                                <th class="simpus-th">Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($loans as $loan)
                                <tr class="simpus-row">
                                    <td class="simpus-td font-bold text-slate-900">{{ $loan->book->title }}</td>
                                    <td class="simpus-td whitespace-nowrap text-xs text-slate-600">{{ $loan->loan_date?->format('d/m/Y') }}</td>
                                    <td class="simpus-td whitespace-nowrap text-xs text-slate-600">{{ $loan->due_date?->format('d/m/Y') }}</td>
                                    <td class="simpus-td whitespace-nowrap text-xs text-slate-600">{{ $loan->return_date?->format('d/m/Y') ?? '-' }}</td>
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
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <span class="text-4xl">📭</span>
                                        <p class="mt-3 font-bold text-slate-800">Anda belum memiliki riwayat peminjaman.</p>
                                        <a href="{{ route('member.catalog') }}" class="mt-4 inline-block text-sm font-bold text-red-600 hover:text-slate-900">Jelajahi katalog buku →</a>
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

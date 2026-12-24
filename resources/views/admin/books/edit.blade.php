<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="simpus-eyebrow">SIMPUS / Katalog / Edit</p>
            <h2 class="simpus-title mt-1">Edit Buku: {{ $book->title }}</h2>
            <p class="simpus-subtitle">Perbarui informasi buku dan stok yang tersedia.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <x-alert />

            <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data" class="simpus-card overflow-hidden">
                @csrf
                @method('PUT')

                <div class="flex items-center gap-3 border-b border-slate-200 bg-slate-50 px-6 py-5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-500 text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" /></svg>
                    </span>
                    <div>
                        <h3 class="font-black text-slate-900">Informasi Buku</h3>
                        <p class="text-xs text-slate-500">Field bertanda * wajib diisi.</p>
                    </div>
                </div>

                <div class="space-y-6 p-6 sm:p-8">
                    <div>
                        <label for="title" class="simpus-label">Judul Buku *</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}" required class="simpus-input">
                        @error('title') <span class="simpus-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="category_id" class="simpus-label">Kategori *</label>
                            <select id="category_id" name="category_id" required class="simpus-input">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" @selected(old('category_id', $book->category_id) == $cat->id)>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="simpus-error">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="isbn" class="simpus-label">ISBN *</label>
                            <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" required class="simpus-input">
                            @error('isbn') <span class="simpus-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="author" class="simpus-label">Penulis *</label>
                            <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}" required class="simpus-input">
                            @error('author') <span class="simpus-error">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="publisher" class="simpus-label">Penerbit *</label>
                            <input type="text" id="publisher" name="publisher" value="{{ old('publisher', $book->publisher) }}" required class="simpus-input">
                            @error('publisher') <span class="simpus-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="year" class="simpus-label">Tahun Terbit *</label>
                            <input type="number" id="year" name="year" value="{{ old('year', $book->year) }}" required min="1900" max="{{ date('Y') + 1 }}" class="simpus-input">
                            @error('year') <span class="simpus-error">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="stock" class="simpus-label">Jumlah Stok *</label>
                            <input type="number" id="stock" name="stock" value="{{ old('stock', $book->stock) }}" required min="0" class="simpus-input">
                            @error('stock') <span class="simpus-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="cover" class="simpus-label">Ganti Cover <span class="font-normal normal-case tracking-normal text-slate-400">(opsional)</span></label>
                        @if ($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover saat ini" class="mb-3 h-28 w-20 rounded-lg object-cover shadow-sm">
                        @endif
                        <input type="file" id="cover" name="cover" accept=".jpg,.jpeg,.png,.webp,.avif" class="simpus-input file:mr-3 file:rounded-lg file:border-0 file:bg-slate-900 file:px-4 file:py-1.5 file:text-xs file:font-bold file:text-white hover:file:bg-red-600">
                        <p class="mt-1.5 text-xs text-slate-400">Format JPG, PNG, WEBP, atau AVIF · Maksimal 10 MB.</p>
                        @error('cover') <span class="simpus-error">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="description" class="simpus-label">Deskripsi / Sinopsis</label>
                        <textarea id="description" name="description" rows="4" class="simpus-input">{{ old('description', $book->description) }}</textarea>
                        @error('description') <span class="simpus-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-5 sm:flex-row sm:items-center sm:justify-end">
                    <a href="{{ route('admin.books.index') }}" class="simpus-btn simpus-btn-ghost">Batal</a>
                    <button type="submit" class="simpus-btn simpus-btn-primary">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        Perbarui Buku
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

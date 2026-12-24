<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="simpus-eyebrow">SIMPUS / Katalog / Baru</p>
            <h2 class="simpus-title mt-1">Tambah Koleksi Buku</h2>
            <p class="simpus-subtitle">Lengkapi informasi buku sebelum disimpan ke katalog.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <x-alert />

            <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="simpus-card overflow-hidden">
                @csrf

                <div class="flex items-center gap-3 border-b border-slate-200 bg-slate-50 px-6 py-5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-600 text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                    </span>
                    <div>
                        <h3 class="font-black text-slate-900">Informasi Buku</h3>
                        <p class="text-xs text-slate-500">Field bertanda * wajib diisi.</p>
                    </div>
                </div>

                <div class="space-y-6 p-6 sm:p-8">
                    <div>
                        <label for="title" class="simpus-label">Judul Buku *</label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" required placeholder="Contoh: Dasar Pemrograman Web Modern" class="simpus-input">
                        @error('title') <span class="simpus-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="category_id" class="simpus-label">Kategori *</label>
                            <select id="category_id" name="category_id" required class="simpus-input">
                                <option value="">Pilih Kategori</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="simpus-error">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="isbn" class="simpus-label">ISBN *</label>
                            <input type="text" id="isbn" name="isbn" value="{{ old('isbn') }}" required placeholder="978-xxx-xxx-x" class="simpus-input">
                            @error('isbn') <span class="simpus-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="author" class="simpus-label">Penulis *</label>
                            <input type="text" id="author" name="author" value="{{ old('author') }}" required class="simpus-input">
                            @error('author') <span class="simpus-error">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="publisher" class="simpus-label">Penerbit *</label>
                            <input type="text" id="publisher" name="publisher" value="{{ old('publisher') }}" required class="simpus-input">
                            @error('publisher') <span class="simpus-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="year" class="simpus-label">Tahun Terbit *</label>
                            <input type="number" id="year" name="year" value="{{ old('year', date('Y')) }}" required min="1900" max="{{ date('Y') + 1 }}" class="simpus-input">
                            @error('year') <span class="simpus-error">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="stock" class="simpus-label">Jumlah Stok *</label>
                            <input type="number" id="stock" name="stock" value="{{ old('stock', 1) }}" required min="0" class="simpus-input">
                            @error('stock') <span class="simpus-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="cover" class="simpus-label">Cover Buku <span class="font-normal normal-case tracking-normal text-slate-400">(opsional)</span></label>
                        <input type="file" id="cover" name="cover" accept=".jpg,.jpeg,.png,.webp,.avif" class="simpus-input file:mr-3 file:rounded-lg file:border-0 file:bg-slate-900 file:px-4 file:py-1.5 file:text-xs file:font-bold file:text-white hover:file:bg-red-600">
                        <p class="mt-1.5 text-xs text-slate-400">Format JPG, PNG, WEBP, atau AVIF · Maksimal 10 MB.</p>
                        @error('cover') <span class="simpus-error">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="description" class="simpus-label">Deskripsi / Sinopsis</label>
                        <textarea id="description" name="description" rows="4" placeholder="Tuliskan sinopsis singkat buku..." class="simpus-input">{{ old('description') }}</textarea>
                        @error('description') <span class="simpus-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-5 sm:flex-row sm:items-center sm:justify-end">
                    <a href="{{ route('admin.books.index') }}" class="simpus-btn simpus-btn-ghost">Batal</a>
                    <button type="submit" class="simpus-btn simpus-btn-primary">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        Simpan Buku
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

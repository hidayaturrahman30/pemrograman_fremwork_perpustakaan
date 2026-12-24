<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="simpus-eyebrow">SIMPUS / Manajemen / Edit</p>
            <h2 class="simpus-title mt-1">Edit Kategori</h2>
            <p class="simpus-subtitle">Perbarui nama dan slug kategori buku.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <x-alert />

            <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="simpus-card overflow-hidden">
                @csrf
                @method('PUT')

                <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
                    <h3 class="font-black text-slate-900">Informasi Kategori</h3>
                </div>

                <div class="p-6 sm:p-8">
                    <label for="name" class="simpus-label">Nama Kategori *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required class="simpus-input">
                    @error('name') <span class="simpus-error">{{ $message }}</span> @enderror
                    <p class="mt-2 text-xs text-slate-400">Slug saat ini: <span class="font-mono font-bold">{{ $category->slug }}</span></p>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-5 sm:flex-row sm:items-center sm:justify-end">
                    <a href="{{ route('admin.categories.index') }}" class="simpus-btn simpus-btn-ghost">Batal</a>
                    <button type="submit" class="simpus-btn simpus-btn-primary">Perbarui Kategori</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

<x-guest-layout>
    <div class="mb-7">
        <p class="simpus-eyebrow">Selamat Datang Kembali</p>
        <h1 class="mt-2 text-2xl font-black uppercase tracking-tight text-slate-900">Masuk ke SIMPUS</h1>
        <p class="mt-1 text-sm text-slate-500">Gunakan akun Anda untuk mengakses perpustakaan.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4 flex items-center justify-between gap-3">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-red-600 focus:ring-red-500" name="remember">
                <span>Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-xs font-bold text-red-600 hover:text-slate-900" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif
        </div>

        <button type="submit" class="simpus-btn simpus-btn-primary mt-7 w-full">
            Masuk Sekarang
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8-8 8" /></svg>
        </button>

        @if (Route::has('register'))
            <p class="mt-6 text-center text-xs text-slate-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-black text-red-600 hover:text-slate-900">Daftar sebagai anggota</a>
            </p>
        @endif
    </form>
</x-guest-layout>

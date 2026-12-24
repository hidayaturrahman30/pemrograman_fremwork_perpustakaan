<nav x-data="{ open: false }" class="sticky top-0 z-50 border-b-2 border-red-600 bg-ink-950 shadow-lg">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between gap-6">

            <!-- Logo -->
            <div class="flex shrink-0 items-center">
                <a href="{{ route('dashboard') }}" class="flex flex-col justify-center">
                    <span class="text-3xl font-black italic uppercase leading-none tracking-tighter text-white">
                        SIM<span class="text-red-600">PUS</span>
                    </span>
                    <span class="mt-1.5 flex gap-1">
                        <span class="h-1 w-8 rounded-full bg-red-600"></span>
                        <span class="h-1 w-4 rounded-full bg-aqua-400"></span>
                    </span>
                </a>
            </div>

            <!-- Menu desktop -->
            <div class="hidden flex-1 items-center justify-center gap-1 sm:flex">
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="simpus-nav-link {{ request()->routeIs('admin.dashboard') ? 'simpus-nav-link-active' : '' }}">Dashboard</a>
                    <a href="{{ route('admin.categories.index') }}" class="simpus-nav-link {{ request()->routeIs('admin.categories.*') ? 'simpus-nav-link-active' : '' }}">Kategori</a>
                    <a href="{{ route('admin.books.index') }}" class="simpus-nav-link {{ request()->routeIs('admin.books.*') ? 'simpus-nav-link-active' : '' }}">Koleksi Buku</a>
                    <a href="{{ route('admin.loans.index') }}" class="simpus-nav-link {{ request()->routeIs('admin.loans.*') ? 'simpus-nav-link-active' : '' }}">Peminjaman</a>
                @else
                    <a href="{{ route('member.catalog') }}" class="simpus-nav-link {{ request()->routeIs('member.catalog*') ? 'simpus-nav-link-active' : '' }}">Katalog Buku</a>
                    <a href="{{ route('member.history') }}" class="simpus-nav-link {{ request()->routeIs('member.history') ? 'simpus-nav-link-active' : '' }}">Riwayat Pinjam</a>
                @endif
            </div>

            <!-- Pengguna desktop -->
            <div class="hidden items-center gap-3 sm:flex">
                <span class="rounded-md bg-red-600 px-3 py-1.5 text-[10px] font-black uppercase tracking-widest text-white">
                    {{ Auth::user()->role }}
                </span>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-3 rounded-xl border border-white/10 bg-ink-800 px-4 py-2.5 text-sm font-bold text-white transition hover:border-aqua-400/60">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-red-600 text-xs font-black text-white">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span class="max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                            <svg class="h-4 w-4 text-aqua-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="border-b border-slate-100 bg-slate-50 px-4 py-3">
                            <p class="text-[10px] font-black uppercase tracking-widest text-red-600">{{ Auth::user()->role }}</p>
                            <p class="mt-0.5 text-sm font-bold text-slate-900">{{ Auth::user()->name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ Auth::user()->email }}</p>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profil Saya') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Tombol menu mobile -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open" class="rounded-lg p-2 text-white transition hover:bg-white/10" :aria-expanded="open" aria-label="Buka menu">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu mobile -->
    <div x-show="open" x-transition class="border-t border-white/10 bg-ink-950 sm:hidden">
        <div class="space-y-1 px-4 py-4">
            @if (Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-4 py-3 text-sm font-bold uppercase tracking-wider text-slate-300 hover:bg-white/10 hover:text-white">Dashboard</a>
                <a href="{{ route('admin.categories.index') }}" class="block rounded-lg px-4 py-3 text-sm font-bold uppercase tracking-wider text-slate-300 hover:bg-white/10 hover:text-white">Kategori</a>
                <a href="{{ route('admin.books.index') }}" class="block rounded-lg px-4 py-3 text-sm font-bold uppercase tracking-wider text-slate-300 hover:bg-white/10 hover:text-white">Koleksi Buku</a>
                <a href="{{ route('admin.loans.index') }}" class="block rounded-lg px-4 py-3 text-sm font-bold uppercase tracking-wider text-slate-300 hover:bg-white/10 hover:text-white">Peminjaman</a>
            @else
                <a href="{{ route('member.catalog') }}" class="block rounded-lg px-4 py-3 text-sm font-bold uppercase tracking-wider text-slate-300 hover:bg-white/10 hover:text-white">Katalog Buku</a>
                <a href="{{ route('member.history') }}" class="block rounded-lg px-4 py-3 text-sm font-bold uppercase tracking-wider text-slate-300 hover:bg-white/10 hover:text-white">Riwayat Pinjam</a>
            @endif
            <a href="{{ route('profile.edit') }}" class="block rounded-lg px-4 py-3 text-sm font-bold uppercase tracking-wider text-slate-300 hover:bg-white/10 hover:text-white">Profil Saya</a>
        </div>

        <div class="border-t border-white/10 px-6 py-5">
            <p class="font-bold text-white">{{ Auth::user()->name }}</p>
            <p class="mt-0.5 text-sm text-slate-400">{{ Auth::user()->email }}</p>
            <span class="mt-3 inline-block rounded bg-red-600 px-3 py-1 text-[10px] font-black uppercase tracking-widest text-white">{{ Auth::user()->role }}</span>

            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button type="submit" class="simpus-btn simpus-btn-primary w-full">Log Out</button>
            </form>
        </div>
    </div>
</nav>

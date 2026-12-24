<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="simpus-eyebrow">SIMPUS / Akun</p>
            <h2 class="simpus-title mt-1">Profil Saya</h2>
            <p class="simpus-subtitle">Kelola informasi pribadi dan kata sandi akun Anda.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="simpus-card p-6 sm:p-8">
                @include('profile.partials.update-profile-information-form')
            </section>

            <section class="simpus-card p-6 sm:p-8">
                @include('profile.partials.update-password-form')
            </section>

            <section class="simpus-card border-red-200 p-6 sm:p-8">
                @include('profile.partials.delete-user-form')
            </section>
        </div>
    </div>
</x-app-layout>

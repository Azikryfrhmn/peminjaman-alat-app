<x-guest-layout>
    <div class="w-full max-w-md rounded-[1.75rem] bg-white p-8 text-slate-900 shadow-[0_20px_70px_rgba(15,23,42,0.14)] ring-1 ring-slate-200 dark:bg-slate-900 dark:text-slate-100 dark:ring-slate-700">
        <div class="mb-8 text-center">
            <div class="mx-auto mb-4 inline-flex items-center gap-3 rounded-2xl bg-sky-600 px-4 py-3 text-white shadow-lg shadow-sky-600/20">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white/15">
                    <x-application-logo class="h-6 w-6 fill-current" />
                </span>
                <span class="text-sm font-semibold uppercase tracking-[0.18em]">Peminjaman Alat</span>
            </div>
            <h2 class="text-3xl font-semibold text-slate-900 dark:text-slate-100">Buat akun user</h2>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Akun baru otomatis dibuat sebagai user peminjam.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="name" :value="__('Nama Lengkap')" />
                <x-text-input id="name" class="mt-1 block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 shadow-sm focus:border-sky-600 focus:bg-white focus:ring-sky-600 dark:border-gray-700 dark:bg-slate-900 dark:text-gray-100" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="mt-1 block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 shadow-sm focus:border-sky-600 focus:bg-white focus:ring-sky-600 dark:border-gray-700 dark:bg-slate-900 dark:text-gray-100" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="mt-1 block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 shadow-sm focus:border-sky-600 focus:bg-white focus:ring-sky-600 dark:border-gray-700 dark:bg-slate-900 dark:text-gray-100"
                                type="password"
                                name="password"
                                required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
                <x-text-input id="password_confirmation" class="mt-1 block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 shadow-sm focus:border-sky-600 focus:bg-white focus:ring-sky-600 dark:border-gray-700 dark:bg-slate-900 dark:text-gray-100"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between gap-4 pt-2">
                <a class="text-sm font-medium text-sky-700 hover:text-sky-900 dark:text-sky-300 dark:hover:text-white" href="{{ route('login') }}">
                    {{ __('Sudah punya akun? Masuk') }}
                </a>

                <x-primary-button class="rounded-xl px-5 py-3">
                    {{ __('Daftar') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>

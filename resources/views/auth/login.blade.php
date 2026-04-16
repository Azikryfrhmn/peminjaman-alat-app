<x-guest-layout>
    <div class="w-full max-w-6xl overflow-hidden rounded-[1.75rem] bg-white text-slate-900 shadow-[0_20px_70px_rgba(15,23,42,0.14)] ring-1 ring-slate-200 dark:bg-slate-900 dark:text-slate-100 dark:ring-slate-700">
        <div class="grid lg:grid-cols-5">
            <div class="hidden lg:flex lg:col-span-2 flex-col justify-between bg-[radial-gradient(circle_at_top_right,_rgba(59,130,246,0.18),_transparent_36%),linear-gradient(180deg,_#f8fbff,_#eaf2ff)] px-10 py-12 text-slate-900 dark:bg-[radial-gradient(circle_at_top_right,_rgba(59,130,246,0.12),_transparent_36%),linear-gradient(180deg,_#0f172a,_#172554)] dark:text-slate-100">
                <div>
                    <div class="flex items-center justify-between">
                        <div class="text-3xl font-semibold tracking-tight text-sky-700 dark:text-sky-300">Peminjaman Alat</div>
                        <div class="rounded-2xl bg-white px-3 py-2 text-right text-xs font-semibold uppercase tracking-[0.18em] text-slate-500 shadow-sm ring-1 ring-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:ring-slate-700">
                            Internal
                        </div>
                    </div>

                    <div class="mt-10 space-y-5">
                        <div class="inline-flex rounded-full bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm">
                            Login Akses Sistem
                        </div>
                        <div class="rounded-3xl border border-white/60 bg-white/75 p-6 shadow-[0_16px_40px_rgba(15,23,42,0.08)] backdrop-blur dark:border-slate-700/60 dark:bg-slate-900/50">
                            <div class="flex items-start gap-4">
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-sky-600 text-white shadow-sm">
                                    <svg viewBox="0 0 24 24" class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14.7 6.3l3-3a2.1 2.1 0 0 1 3 3l-3 3" />
                                        <path d="M7.2 13.8l7.5-7.5 3 3-7.5 7.5" />
                                        <path d="M4.5 19.5l2.8-2.8" />
                                        <path d="M2.5 15.5l3.8-3.8 2 2-3.8 3.8z" />
                                        <path d="M9.5 14.5l4 4" />
                                        <path d="M14.2 9.8l3.5 3.5" />
                                    </svg>
                                </div>
                                <div>
                                    <h1 class="max-w-md text-4xl font-semibold leading-tight text-slate-900 dark:text-slate-100">
                                        Akses cepat untuk admin, petugas, dan user.
                                    </h1>
                                    <p class="mt-3 max-w-md text-sm leading-6 text-slate-600 dark:text-slate-300">
                                        Masuk ke sistem untuk mengelola alat, memproses peminjaman, dan memantau riwayat penggunaan alat secara terpusat.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="max-w-md text-sm leading-6 text-slate-600 dark:text-slate-300">
                    Platform peminjaman alat terpercaya banyak kalangan.
                </p>
            </div>

            <div class="lg:col-span-3 px-6 py-10 sm:px-10">
                <div class="mx-auto w-full max-w-md">
                    <div class="mb-8 text-center">
                        <div class="mx-auto mb-4 inline-flex items-center gap-3 rounded-2xl bg-sky-600 px-4 py-3 text-white shadow-lg shadow-sky-600/20">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white/15">
                                <x-application-logo class="h-6 w-6 fill-current" />
                            </span>
                            <span class="text-sm font-semibold uppercase tracking-[0.18em]">Peminjaman Alat</span>
                        </div>
                        <h2 class="text-3xl font-semibold text-slate-900 dark:text-slate-100">Masuk ke akun Anda</h2>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Gunakan akun demo yang sudah disiapkan untuk mencoba fitur sistem.</p>
                    </div>

                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        <div>
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" class="mt-1 block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 shadow-sm transition focus:border-sky-600 focus:bg-white focus:ring-sky-600 dark:border-gray-700 dark:bg-slate-900 dark:text-gray-100" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="password" :value="__('Password')" />
                            <x-text-input id="password" class="mt-1 block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 shadow-sm transition focus:border-sky-600 focus:bg-white focus:ring-sky-600 dark:border-gray-700 dark:bg-slate-900 dark:text-gray-100"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-slate-600 dark:text-gray-400">
                                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-sky-600 shadow-sm focus:ring-sky-600 dark:border-gray-700 dark:bg-gray-900" name="remember">
                                <span>{{ __('Remember me') }}</span>
                            </label>

                            @if (Route::has('password.request'))
                                <a class="text-sm font-medium text-sky-700 hover:text-sky-900 dark:text-sky-300 dark:hover:text-white" href="{{ route('password.request') }}">
                                    {{ __('Forgot password?') }}
                                </a>
                            @endif
                        </div>

                        <x-primary-button class="w-full justify-center rounded-xl bg-sky-600 px-4 py-3 text-base font-semibold text-white hover:bg-sky-700">
                            {{ __('Log in') }}
                        </x-primary-button>

                        <div class="text-center text-sm text-slate-600 dark:text-slate-400">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="font-semibold text-sky-700 hover:text-sky-900 dark:text-sky-300 dark:hover:text-white">
                                Daftar sebagai user
                            </a>
                        </div>
                    </form>

                    <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600 shadow-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
                        <p class="font-semibold text-slate-900 dark:text-slate-100">Akun demo</p>
                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900">
                                <div class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500 dark:text-slate-400">Admin</div>
                                <div class="mt-2 font-medium text-slate-900 dark:text-slate-100">admin@gmail.com</div>
                                <div class="text-sm text-slate-500 dark:text-slate-400">Password: 123456</div>
                            </div>
                            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900">
                                <div class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500 dark:text-slate-400">Petugas</div>
                                <div class="mt-2 font-medium text-slate-900 dark:text-slate-100">petugas1@gmail.com</div>
                                <div class="text-sm text-slate-500 dark:text-slate-400">Password: 123456</div>
                            </div>
                            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900">
                                <div class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500 dark:text-slate-400">User</div>
                                <div class="mt-2 font-medium text-slate-900 dark:text-slate-100">peminjam1@gmail.com</div>
                                <div class="text-sm text-slate-500 dark:text-slate-400">Password: 12345678</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>

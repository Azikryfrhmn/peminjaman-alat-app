<nav
    x-data="{
        open: false,
        theme: window.appTheme?.value ?? (document.documentElement.classList.contains('dark') ? 'dark' : 'light'),
        toggleTheme() {
            window.appTheme?.toggle();
            this.theme = window.appTheme?.value ?? this.theme;
        },
        syncTheme(event) {
            this.theme = event.detail?.theme === 'dark' ? 'dark' : 'light';
        }
    }"
    x-init="window.addEventListener('theme-updated', syncTheme)"
    class="border-b border-slate-200 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100"
>
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-sky-600 text-white shadow-sm">
                            <x-application-logo class="h-5 w-5 fill-current" />
                        </span>
                        <span class="hidden text-sm font-semibold uppercase tracking-[0.18em] text-slate-900 sm:block dark:text-slate-100">{{ config('app.name', 'Laravel') }}</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden items-center space-x-3 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="theme-nav-link {{ request()->routeIs('dashboard') ? 'theme-nav-link-active' : 'theme-nav-link-inactive' }}">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @php
                        $roleRoutes = [
                            \App\Models\User::ROLE_ADMIN => route('admin.index'),
                            \App\Models\User::ROLE_PETUGAS => route('petugas.index'),
                            \App\Models\User::ROLE_USER => route('user.index'),
                        ];
                        $currentRole = auth()->user()?->role;
                    @endphp

                    <div class="flex items-center gap-2 rounded-full border border-slate-200 bg-white px-2 py-1 shadow-sm dark:border-slate-700 dark:bg-slate-800">
                        @foreach ($roleRoutes as $role => $url)
                            <a href="{{ $url }}" class="rounded-full px-4 py-2 text-sm font-semibold transition {{ $currentRole === $role ? 'bg-sky-600 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-950 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-white' }}">
                                {{ ucfirst($role) }}
                            </a>
                        @endforeach
                    </div>

                    <button
                        type="button"
                        @click="toggleTheme()"
                        class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-sky-200 hover:bg-sky-50 hover:text-sky-700 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:border-sky-700 dark:hover:bg-slate-700 dark:hover:text-sky-300"
                        :aria-label="theme === 'dark' ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                    >
                        <svg x-show="theme === 'light'" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v2m0 14v2m8.485-8.485h2M1.515 12h2m13.364 6.364l1.414 1.414M4.01 4.01l1.414 1.414m12.02 0l1.414-1.414M4.01 19.99l1.414-1.414M12 8a4 4 0 100 8 4 4 0 000-8z" />
                        </svg>
                        <svg x-show="theme === 'dark'" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                        </svg>
                        <span x-text="theme === 'dark' ? 'Dark' : 'Light'"></span>
                    </button>

                    @if ($currentRole === \App\Models\User::ROLE_ADMIN)
                        <x-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')" class="theme-nav-link {{ request()->routeIs('admin.categories.*') ? 'theme-nav-link-active' : 'theme-nav-link-inactive' }}">
                            {{ __('Kategori') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.tools.index')" :active="request()->routeIs('admin.tools.*')" class="theme-nav-link {{ request()->routeIs('admin.tools.*') ? 'theme-nav-link-active' : 'theme-nav-link-inactive' }}">
                            {{ __('Alat') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-sky-200 hover:bg-sky-50 hover:text-sky-700 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:border-sky-700 dark:hover:bg-sky-950/40 dark:hover:text-sky-300">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1 text-slate-400 dark:text-slate-300">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center rounded-md p-2 text-slate-600 hover:bg-slate-100 hover:text-slate-900 focus:outline-none dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-slate-200 bg-white sm:hidden dark:border-slate-700 dark:bg-slate-900">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
            <div class="pt-4 pb-1 border-t border-slate-200 dark:border-slate-700">
                <div class="px-4">
                    <div class="font-medium text-base text-slate-900 dark:text-slate-100">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-slate-600 dark:text-slate-400">{{ Auth::user()->email }}</div>
                </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <button
                    type="button"
                    @click="toggleTheme()"
                    class="mx-4 mt-2 inline-flex w-[calc(100%-2rem)] items-center justify-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800"
                >
                    <span x-text="theme === 'dark' ? 'Mode Gelap' : 'Mode Terang'"></span>
                </button>

                <div class="px-4 pt-2">
                    <div class="mb-2 text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Switch Role</div>
                    <div class="grid gap-2">
                        <a href="{{ route('dashboard') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                            Dashboard
                        </a>
                        @if (auth()->user()?->role === \App\Models\User::ROLE_ADMIN)
                            <a href="{{ route('admin.categories.index') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                                Kategori
                            </a>
                            <a href="{{ route('admin.tools.index') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                                Alat
                            </a>
                        @endif
                        <a href="{{ route('admin.index') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                            Admin
                        </a>
                        <a href="{{ route('petugas.index') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                            Petugas
                        </a>
                        <a href="{{ route('user.index') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                            User
                        </a>
                    </div>
                </div>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

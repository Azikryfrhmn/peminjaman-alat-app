<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-sky-600 text-white shadow-sm shadow-sky-600/20">
                <svg viewBox="0 0 24 24" class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14.7 6.3l3-3a2.1 2.1 0 0 1 3 3l-3 3" />
                    <path d="M7.2 13.8l7.5-7.5 3 3-7.5 7.5" />
                    <path d="M4.5 19.5l2.8-2.8" />
                    <path d="M2.5 15.5l3.8-3.8 2 2-3.8 3.8z" />
                    <path d="M9.5 14.5l4 4" />
                    <path d="M14.2 9.8l3.5 3.5" />
                </svg>
            </div>
            <div class="flex flex-col gap-1">
            <h2 class="font-semibold text-xl text-slate-800 dark:text-gray-100 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                {{ 'Role aktif: ' . ucfirst($stats['role']) }}
            </p>
        </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="theme-card p-6">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-sky-600 dark:text-sky-400">Data Terbaru</p>
                        <h3 class="mt-1 text-2xl font-semibold text-slate-900 dark:text-slate-100">Ringkasan perubahan terakhir</h3>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Kalau ada peminjaman atau aktivitas baru, kartu ini akan langsung menampilkan informasi paling baru.</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300">
                        <div class="font-semibold text-slate-900 dark:text-slate-100">Update terakhir</div>
                        <div>
                            {{ optional($stats['latest_activity']?->created_at ?? $stats['latest_borrowing']?->updated_at)->format('d M Y H:i') ?? 'Belum ada data terbaru' }}
                        </div>
                    </div>
                </div>

                <div class="mt-5 grid gap-4 md:grid-cols-2">
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-700 dark:bg-slate-950/40">
                        <div class="text-sm text-slate-500 dark:text-slate-400">Aktivitas terbaru</div>
                        @if ($stats['latest_activity'])
                            <div class="mt-2 text-base font-medium text-slate-900 dark:text-slate-100">
                                {{ $stats['latest_activity']->aktivitas }}
                            </div>
                            <div class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                {{ $stats['latest_activity']->user?->name ?? 'System' }} - {{ $stats['latest_activity']->created_at->format('d M Y H:i') }}
                            </div>
                        @else
                            <div class="mt-2 text-sm text-slate-500 dark:text-slate-400">Belum ada aktivitas yang tercatat.</div>
                        @endif
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-700 dark:bg-slate-950/40">
                        <div class="text-sm text-slate-500 dark:text-slate-400">Transaksi terbaru</div>
                        @if ($stats['latest_borrowing'])
                            <div class="mt-2 text-base font-medium text-slate-900 dark:text-slate-100">
                                {{ $stats['latest_borrowing']->nama_peminjam ?? $stats['latest_borrowing']->user?->name ?? '-' }} - {{ $stats['latest_borrowing']->tool?->name ?? '-' }}
                            </div>
                            <div class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Status: {{ ucfirst($stats['latest_borrowing']->status) }} - {{ optional($stats['latest_borrowing']->updated_at)->format('d M Y H:i') ?? '-' }}
                            </div>
                        @else
                            <div class="mt-2 text-sm text-slate-500 dark:text-slate-400">Belum ada transaksi terbaru.</div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div class="theme-card p-6 border-l-4 border-sky-500">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-2xl bg-sky-50 text-sky-700 dark:bg-sky-950/40 dark:text-sky-300">
                        <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14.7 6.3l3-3a2.1 2.1 0 0 1 3 3l-3 3" />
                            <path d="M7.2 13.8l7.5-7.5 3 3-7.5 7.5" />
                            <path d="M4.5 19.5l2.8-2.8" />
                        </svg>
                    </div>
                    <div class="text-sm text-slate-500 dark:text-slate-400">Total Alat</div>
                    <div class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['tools'] }}</div>
                    <div class="mt-2 text-xs text-slate-500 dark:text-slate-400">Paling baru: {{ optional($stats['latest_borrowing']?->updated_at)->format('d M Y H:i') ?? '-' }}</div>
                </div>
                <div class="theme-card p-6 border-l-4 border-cyan-500">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-2xl bg-cyan-50 text-cyan-700 dark:bg-cyan-950/40 dark:text-cyan-300">
                        <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 7L10 17l-4-4" />
                        </svg>
                    </div>
                    <div class="text-sm text-slate-500 dark:text-slate-400">Alat Tersedia</div>
                    <div class="mt-2 text-3xl font-semibold text-sky-700">{{ $stats['available_tools'] }}</div>
                    <div class="mt-2 text-xs text-slate-500 dark:text-slate-400">Stok yang siap dipakai saat ini</div>
                </div>
                <div class="theme-card p-6 border-l-4 border-amber-500">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300">
                        <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 8v4l3 2" />
                            <circle cx="12" cy="12" r="9" />
                        </svg>
                    </div>
                    <div class="text-sm text-slate-500 dark:text-slate-400">Peminjaman Menunggu</div>
                    <div class="mt-2 text-3xl font-semibold text-amber-600">{{ $stats['pending_borrowings'] }}</div>
                    <div class="mt-2 text-xs text-slate-500 dark:text-slate-400">Perlu persetujuan petugas</div>
                </div>
                <div class="theme-card p-6 border-l-4 border-indigo-500">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-300">
                        <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 12h16" />
                            <path d="M12 4v16" />
                        </svg>
                    </div>
                    <div class="text-sm text-slate-500 dark:text-slate-400">Peminjaman Aktif</div>
                    <div class="mt-2 text-3xl font-semibold text-indigo-600">{{ $stats['active_borrowings'] }}</div>
                    <div class="mt-2 text-xs text-slate-500 dark:text-slate-400">Sedang dipinjam atau menunggu pengembalian</div>
                </div>
                <div class="theme-card p-6 border-l-4 border-rose-500">
                    <div class="text-sm text-slate-500 dark:text-slate-400">Peminjaman Ditolak</div>
                    <div class="mt-2 text-3xl font-semibold text-rose-600">{{ $stats['rejected_borrowings'] }}</div>
                    <div class="mt-2 text-xs text-slate-500 dark:text-slate-400">Sudah diproses tetapi tidak disetujui</div>
                </div>
                <div class="theme-card p-6 border-l-4 border-emerald-500">
                    <div class="text-sm text-slate-500 dark:text-slate-400">Peminjaman Selesai</div>
                    <div class="mt-2 text-3xl font-semibold text-emerald-600">{{ $stats['finished_borrowings'] }}</div>
                    <div class="mt-2 text-xs text-slate-500 dark:text-slate-400">Transaksi yang sudah ditutup</div>
                </div>
                <div class="theme-card p-6 border-l-4 border-slate-500">
                    <div class="text-sm text-slate-500 dark:text-slate-400">Total User</div>
                    <div class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['users'] }}</div>
                    <div class="mt-2 text-xs text-slate-500 dark:text-slate-400">Akun yang terdaftar di sistem</div>
                </div>
                <div class="theme-card p-6 border-l-4 border-violet-500">
                    <div class="text-sm text-slate-500 dark:text-slate-400">Kategori</div>
                    <div class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['categories'] }}</div>
                    <div class="mt-2 text-xs text-slate-500 dark:text-slate-400">Kelompok alat yang tersedia</div>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="theme-card p-6">
                    <h3 class="theme-section-title mb-4">Aktivitas Terakhir</h3>
                    <div class="space-y-3">
                        @forelse ($stats['recent_logs'] as $log)
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 shadow-sm">
                                <div class="text-sm text-slate-500 dark:text-slate-400">
                                    {{ $log->user?->name ?? 'System' }} - {{ $log->created_at->format('d M Y H:i') }}
                                </div>
                                <div class="text-slate-900 dark:text-slate-100">{{ $log->aktivitas }}</div>
                            </div>
                        @empty
                            <div class="text-slate-500 dark:text-slate-400">Belum ada aktivitas.</div>
                        @endforelse
                    </div>
                </div>

                <div class="theme-card p-6">
                    <h3 class="theme-section-title mb-4">Transaksi Terbaru</h3>
                    <div class="space-y-3">
                        @forelse ($stats['recent_borrowings'] as $borrowing)
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 shadow-sm dark:border-slate-700 dark:bg-slate-950/40">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="text-sm text-slate-500 dark:text-slate-400">
                                        {{ $borrowing->nama_peminjam ?? $borrowing->user?->name }} - {{ $borrowing->tool?->name }}
                                    </div>
                                    <x-status-badge>{{ $borrowing->status }}</x-status-badge>
                                </div>
                                <div class="mt-2 text-sm text-slate-700 dark:text-slate-200">
                                    Pengajuan: {{ optional($borrowing->tanggal_pengajuan)->format('d M Y H:i') ?? optional($borrowing->created_at)->format('d M Y H:i') }}
                                </div>
                                <div class="text-sm text-slate-700 dark:text-slate-200">
                                    Pinjam: {{ optional($borrowing->tanggal_pinjam)->format('d M Y') ?? '-' }}
                                </div>
                                <div class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                                    Terakhir update: {{ optional($borrowing->updated_at)->format('d M Y H:i') ?? '-' }}
                                </div>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-4 text-slate-500 dark:border-slate-700 dark:bg-slate-950/40 dark:text-slate-400">
                                Belum ada transaksi.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

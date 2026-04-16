<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-slate-900 text-white shadow-sm shadow-slate-900/20 dark:bg-sky-600">
                <svg viewBox="0 0 24 24" class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14.7 6.3l3-3a2.1 2.1 0 0 1 3 3l-3 3" />
                    <path d="M7.2 13.8l7.5-7.5 3 3-7.5 7.5" />
                    <path d="M4.5 19.5l2.8-2.8" />
                    <path d="M2.5 15.5l3.8-3.8 2 2-3.8 3.8z" />
                </svg>
            </div>
            <div class="flex flex-col gap-1">
            <h2 class="font-semibold text-xl text-slate-800 dark:text-gray-100 leading-tight">
                {{ __('Dashboard Admin') }}
            </h2>
            <p class="text-sm text-slate-500 dark:text-gray-400">Kelola peminjaman, pantau status, dan lihat detail transaksi dari satu layar.</p>
        </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="theme-card p-6">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h3 class="theme-section-title">Menu Admin</h3>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Gunakan menu berikut untuk mengelola kategori dan alat yang akan dipakai user saat peminjaman.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('admin.categories.index') }}" class="rounded-xl bg-sky-600 px-4 py-2 text-white hover:bg-sky-700">Kelola Kategori</a>
                        <a href="{{ route('admin.tools.index') }}" class="rounded-xl bg-slate-900 px-4 py-2 text-white hover:bg-slate-800 dark:bg-slate-700 dark:hover:bg-slate-600">Kelola Alat</a>
                    </div>
                </div>
            </div>

            <div class="theme-card p-6">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <h3 class="theme-section-title">Stok Alat</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Pantau stok alat bangunan yang masih tersedia.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-slate-500 dark:text-gray-400 uppercase tracking-wide text-xs">
                            <tr>
                                <th class="py-3">Nama Alat</th>
                                <th class="py-3">Kategori</th>
                                <th class="py-3">Stok</th>
                                <th class="py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($tools as $tool)
                                <tr>
                                    <td class="py-3 font-medium text-slate-900 dark:text-gray-100">{{ $tool->name }}</td>
                                    <td class="py-3 text-slate-700 dark:text-gray-200">{{ $tool->category?->name ?? '-' }}</td>
                                    <td class="py-3 text-slate-700 dark:text-gray-200">{{ $tool->stock }}</td>
                                    <td class="py-3">
                                        @if ($tool->stock > 0)
                                            <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-300">Tersedia</span>
                                        @else
                                            <span class="rounded-full bg-rose-100 px-2.5 py-1 text-xs font-semibold text-rose-800 ring-1 ring-rose-300">Habis</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-4 text-gray-500 dark:text-gray-400">Belum ada data alat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="theme-card p-6">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <h3 class="theme-section-title">Semua Peminjaman</h3>
                    <form method="GET" class="flex flex-wrap items-center gap-2">
                        <select name="kategori" class="rounded-xl border-slate-200 bg-slate-50 dark:border-gray-700 dark:bg-slate-900 dark:text-gray-100">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->name }}" @selected($selectedCategory === $category->name)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <select name="status" class="rounded-xl border-slate-200 bg-slate-50 dark:border-gray-700 dark:bg-slate-900 dark:text-gray-100">
                            <option value="">Semua Status</option>
                            @foreach ([
                                'menunggu' => 'Menunggu',
                                'dipinjam' => 'Dipinjam',
                                'ditolak' => 'Ditolak',
                                'pengembalian' => 'Pengembalian',
                            ] as $value => $label)
                                <option value="{{ $value }}" @selected($selectedStatus === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button class="rounded-xl bg-sky-600 px-4 py-2 text-white hover:bg-sky-700">Filter</button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                            <thead class="text-left text-slate-500 dark:text-gray-400 uppercase tracking-wide text-xs">
                            <tr>
                                <th class="py-3">Nama Peminjam</th>
                                <th class="py-3">Alat</th>
                                <th class="py-3">Stok Sisa</th>
                                <th class="py-3">Status</th>
                                <th class="py-3">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($borrowings as $borrowing)
                                <tr class="align-top">
                                    <td class="py-3 font-semibold text-slate-900 dark:text-gray-100">
                                        {{ $borrowing->nama_peminjam ?? $borrowing->user?->name ?? '-' }}
                                    </td>
                                    <td class="py-3 text-slate-700 dark:text-gray-200">{{ $borrowing->tool?->name }}</td>
                                    <td class="py-3 text-slate-700 dark:text-gray-200">{{ $borrowing->tool?->stock ?? '-' }}</td>
                                    <td class="py-3"><x-status-badge>{{ $borrowing->status }}</x-status-badge></td>
                                    <td class="py-3 text-slate-700 dark:text-gray-200">
                                        <div class="text-xs text-slate-500">Pengajuan: {{ optional($borrowing->tanggal_pengajuan)->format('d M Y H:i') ?? '-' }}</div>
                                        <div>{{ optional($borrowing->tanggal_pinjam)->format('d M Y') ?? '-' }}</div>
                                        <div class="text-xs text-slate-500">Kembali: {{ optional($borrowing->tanggal_kembali)->format('d M Y') ?? '-' }}</div>
                                    </td>
                                </tr>

                                <x-modal name="admin-borrowing-{{ $borrowing->id }}" focusable>
                                    <div class="p-6">
                                        <div class="flex items-center justify-between">
                                            <h2 class="text-lg font-medium text-slate-900 dark:text-gray-100">Detail Peminjaman</h2>
                                            <button x-on:click="$dispatch('close-modal', 'admin-borrowing-{{ $borrowing->id }}')" class="text-sm text-slate-500 hover:text-slate-700">Tutup</button>
                                        </div>
                                        <div class="mt-4 grid gap-2 text-sm text-slate-800 dark:text-gray-200">
                                            <div><span class="font-semibold">Nama Peminjam:</span> {{ $borrowing->nama_peminjam ?? $borrowing->user?->name ?? '-' }}</div>
                                            <div><span class="font-semibold">User Login:</span> {{ $borrowing->user?->name ?? '-' }}</div>
                                            <div><span class="font-semibold">Alat:</span> {{ $borrowing->tool?->name }}</div>
                                            <div><span class="font-semibold">Kategori:</span> {{ $borrowing->tool?->category?->name ?? '-' }}</div>
                                            <div><span class="font-semibold">Stok Tersisa:</span> {{ $borrowing->tool?->stock ?? '-' }}</div>
                                            <div><span class="font-semibold">Tanggal Pinjam:</span> {{ optional($borrowing->tanggal_pinjam)->format('d M Y') ?? '-' }}</div>
                                            <div><span class="font-semibold">Tanggal Kembali:</span> {{ optional($borrowing->tanggal_kembali)->format('d M Y') ?? '-' }}</div>
                                            <div><span class="font-semibold">Status:</span> {{ $borrowing->status }}</div>
                                            <div><span class="font-semibold">Pengajuan:</span> {{ optional($borrowing->tanggal_pengajuan)->format('d M Y H:i') }}</div>
                                            <div><span class="font-semibold">Disetujui:</span> {{ optional($borrowing->tanggal_disetujui)->format('d M Y H:i') ?? '-' }}</div>
                                            <div><span class="font-semibold">Ditolak:</span> {{ optional($borrowing->tanggal_ditolak)->format('d M Y H:i') ?? '-' }}</div>
                                            <div><span class="font-semibold">Pengembalian diajukan:</span> {{ optional($borrowing->tanggal_pengembalian_diajukan)->format('d M Y H:i') ?? '-' }}</div>
                                            <div><span class="font-semibold">Selesai:</span> {{ optional($borrowing->tanggal_selesai)->format('d M Y H:i') ?? '-' }}</div>
                                            <div><span class="font-semibold">Alasan Tolak:</span> {{ $borrowing->alasan_ditolak ?? '-' }}</div>
                                        </div>
                                    </div>
                                </x-modal>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-4 text-gray-500 dark:text-gray-400">Belum ada data peminjaman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

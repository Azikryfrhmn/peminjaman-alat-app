<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-semibold text-xl text-slate-800 dark:text-gray-100 leading-tight">
                {{ __('Dashboard User') }}
            </h2>
            <p class="text-sm text-slate-500 dark:text-gray-400">Ajukan alat, pantau status, dan ajukan pengembalian dari satu halaman.</p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="rounded-lg bg-sky-50 px-4 py-3 text-sky-700 border border-sky-200">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg bg-red-50 px-4 py-3 text-red-700 border border-red-200">
                    <ul class="list-disc ps-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex justify-center">
                <div class="theme-card w-full max-w-3xl p-6 lg:p-8">
                    <div class="mb-6 text-center">
                        <h3 class="theme-section-title">Ajukan Peminjaman</h3>
                        <p class="mt-2 text-sm text-slate-500 dark:text-gray-400">Isi data peminjaman dengan lengkap agar pengajuan cepat diproses.</p>
                    </div>
                    <div class="mb-5 rounded-2xl border border-sky-200 bg-sky-50 p-4 text-sm text-sky-800 dark:border-sky-900/50 dark:bg-sky-950/40 dark:text-sky-200">
                        Setelah pengajuan dikirim, status akan masuk ke <span class="font-semibold">menunggu</span>. Kamu akan melihat hasil akhirnya di riwayat saat petugas menyetujui atau menolak.
                    </div>
                    <form method="POST" action="{{ route('borrowings.store') }}" class="space-y-5">
                        @csrf
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700 dark:text-gray-300">Nama Peminjam</label>
                            <input
                                type="text"
                                name="nama_peminjam"
                                value="{{ old('nama_peminjam', auth()->user()->name) }}"
                                class="w-full rounded-xl border-slate-200 bg-slate-50 dark:border-gray-700 dark:bg-slate-900 dark:text-gray-100"
                                placeholder="Nama peminjam"
                                required
                            >
                            <p class="mt-1 text-xs text-slate-500 dark:text-gray-400">Bisa diubah jika peminjam ingin memakai nama keterangan tertentu.</p>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-slate-700 dark:text-gray-300">Tanggal Pinjam</label>
                                <input
                                    type="date"
                                    name="tanggal_pinjam"
                                    value="{{ old('tanggal_pinjam') }}"
                                    class="w-full rounded-xl border-slate-200 bg-slate-50 dark:border-gray-700 dark:bg-slate-900 dark:text-gray-100"
                                    required
                                >
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-slate-700 dark:text-gray-300">Tanggal Kembali</label>
                                <input
                                    type="date"
                                    name="tanggal_kembali"
                                    value="{{ old('tanggal_kembali') }}"
                                    class="w-full rounded-xl border-slate-200 bg-slate-50 dark:border-gray-700 dark:bg-slate-900 dark:text-gray-100"
                                    required
                                >
                            </div>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700 dark:text-gray-300">Pilih Alat</label>
                            <select name="tool_id" class="w-full rounded-xl border-slate-200 bg-slate-50 dark:border-gray-700 dark:bg-slate-900 dark:text-gray-100">
                                <option value="">-- pilih alat --</option>
                                @foreach ($tools as $tool)
                                    <option value="{{ $tool->id }}" @selected(old('tool_id') == $tool->id)>
                                        {{ $tool->name }}{{ in_array($tool->id, $borrowedToolIds ?? [], true) ? ' - sedang kamu pinjam' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600 dark:border-gray-700 dark:bg-slate-900 dark:text-gray-300">
                            Kamu masih bisa mengajukan alat lain. Kalau memilih alat yang sama dengan pengajuan aktif, sistem akan menolaknya.
                        </div>
                        <button type="submit" class="inline-flex items-center rounded-xl bg-sky-600 px-4 py-2 text-white hover:bg-sky-700">
                            Ajukan
                        </button>
                    </form>
                </div>
            </div>

            <div class="theme-card p-6">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <h3 class="theme-section-title">Riwayat Peminjaman Saya</h3>
                    <form method="GET" class="flex items-center gap-2">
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
                                <th class="py-3">Status</th>
                                <th class="py-3">Tanggal</th>
                                <th class="py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($borrowings as $borrowing)
                                <tr class="align-top">
                                    <td class="py-3 font-medium text-slate-900 dark:text-gray-100">
                                        {{ $borrowing->nama_peminjam ?? $borrowing->user?->name ?? '-' }}
                                    </td>
                                    <td class="py-3 font-medium text-slate-900 dark:text-gray-100">{{ $borrowing->tool?->name }}</td>
                                    <td class="py-3"><x-status-badge>{{ $borrowing->status }}</x-status-badge></td>
                                    <td class="py-3 text-slate-600 dark:text-gray-300">
                                        <div>Pengajuan: {{ optional($borrowing->tanggal_pengajuan)->format('d M Y H:i') ?? '-' }}</div>
                                        <div>Pinjam: {{ optional($borrowing->tanggal_pinjam)->format('d M Y') ?? '-' }}</div>
                                        @if ($borrowing->status === 'menunggu')
                                            <div class="mt-1 text-amber-600 dark:text-amber-400">Menunggu persetujuan admin/petugas.</div>
                                        @elseif ($borrowing->status === 'ditolak')
                                            <div class="mt-1 text-rose-600 dark:text-rose-400">Tidak disetujui. Silakan lihat alasan di detail.</div>
                                        @elseif ($borrowing->status === 'dipinjam')
                                            <div class="mt-1 text-sky-600 dark:text-sky-400">Sudah disetujui, alat bisa dipinjam.</div>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        <div class="flex flex-wrap gap-2">
                                            <button type="button" class="rounded-xl border border-slate-200 px-3 py-1 text-slate-700 hover:bg-slate-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700"
                                                x-data=""
                                                x-on:click="$dispatch('open-modal', 'borrowing-{{ $borrowing->id }}')">
                                                Detail
                                            </button>
                                            @if ($borrowing->status === 'dipinjam')
                                                <form method="POST" action="{{ route('borrowings.return', $borrowing) }}">
                                                    @csrf
                                                    <button type="submit" class="rounded-xl bg-amber-500 px-3 py-1 text-white hover:bg-amber-600">
                                                        Ajukan Pengembalian
                                                    </button>
                                                </form>
                                            @elseif ($borrowing->status === 'menunggu')
                                                <form method="POST" action="{{ route('borrowings.cancel', $borrowing) }}">
                                                    @csrf
                                                    <button type="submit" class="rounded-xl bg-rose-600 px-3 py-1 text-white hover:bg-rose-700">
                                                        Batalkan
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>

                                <x-modal name="borrowing-{{ $borrowing->id }}" focusable>
                                    <div class="p-6">
                                        <div class="flex items-center justify-between">
                                            <h2 class="text-lg font-medium text-slate-900 dark:text-gray-100">Detail Peminjaman</h2>
                                            <button x-on:click="$dispatch('close-modal', 'borrowing-{{ $borrowing->id }}')" class="text-sm text-slate-500 hover:text-slate-700">Tutup</button>
                                        </div>
                                        <div class="mt-4 space-y-2 text-sm text-slate-700 dark:text-gray-300">
                                            <div><span class="font-semibold">Nama Peminjam:</span> {{ $borrowing->nama_peminjam ?? $borrowing->user?->name ?? '-' }}</div>
                                            <div><span class="font-semibold">Alat:</span> {{ $borrowing->tool?->name }}</div>
                                            <div><span class="font-semibold">Kategori:</span> {{ $borrowing->tool?->category?->name ?? '-' }}</div>
                                            <div><span class="font-semibold">Tanggal Pinjam:</span> {{ optional($borrowing->tanggal_pinjam)->format('d M Y') ?? '-' }}</div>
                                            <div><span class="font-semibold">Tanggal Kembali:</span> {{ optional($borrowing->tanggal_kembali)->format('d M Y') ?? '-' }}</div>
                                            <div><span class="font-semibold">Status:</span> {{ $borrowing->status }}</div>
                                            <div><span class="font-semibold">Pengajuan:</span> {{ optional($borrowing->tanggal_pengajuan)->format('d M Y H:i') ?? '-' }}</div>
                                            <div><span class="font-semibold">Disetujui:</span> {{ optional($borrowing->tanggal_disetujui)->format('d M Y H:i') ?? '-' }}</div>
                                            <div><span class="font-semibold">Ditolak:</span> {{ optional($borrowing->tanggal_ditolak)->format('d M Y H:i') ?? '-' }}</div>
                                            <div><span class="font-semibold">Alasan Tolak:</span> {{ $borrowing->alasan_ditolak ?? '-' }}</div>
                                        </div>
                                    </div>
                                </x-modal>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-gray-500 dark:text-gray-400">Belum ada peminjaman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

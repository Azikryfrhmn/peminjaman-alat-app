<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Alat</h2></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-4"><a class="rounded-md bg-blue-600 px-4 py-2 text-white" href="{{ route('admin.tools.create') }}">Tambah Alat</a></div>
        <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
            <table class="min-w-full text-sm">
                <thead><tr><th class="text-left py-2">Nama</th><th class="text-left py-2">Kategori</th><th class="text-left py-2">Stok</th><th class="text-left py-2">Aksi</th></tr></thead>
                <tbody>
                @foreach($tools as $tool)
                    <tr class="border-t border-gray-200 dark:border-gray-700">
                        <td class="py-3">{{ $tool->name }}</td><td class="py-3">{{ $tool->category?->name }}</td><td class="py-3">{{ $tool->stock }}</td>
                        <td class="py-3 flex gap-2">
                            <a class="rounded-md bg-amber-500 px-3 py-1 text-white" href="{{ route('admin.tools.edit', $tool) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.tools.destroy', $tool) }}">@csrf @method('DELETE')
                                <button class="rounded-md bg-red-600 px-3 py-1 text-white">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div></div>
</x-app-layout>

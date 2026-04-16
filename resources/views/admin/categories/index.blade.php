<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Kategori</h2></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-4"><a class="rounded-md bg-blue-600 px-4 py-2 text-white" href="{{ route('admin.categories.create') }}">Tambah Kategori</a></div>
        <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
            <table class="min-w-full text-sm">
                <thead><tr><th class="text-left py-2">Nama</th><th class="text-left py-2">Jumlah Alat</th><th class="text-left py-2">Aksi</th></tr></thead>
                <tbody>
                @foreach($categories as $category)
                    <tr class="border-t border-gray-200 dark:border-gray-700">
                        <td class="py-3">{{ $category->name }}</td>
                        <td class="py-3">{{ $category->tools_count }}</td>
                        <td class="py-3 flex gap-2">
                            <a class="rounded-md bg-amber-500 px-3 py-1 text-white" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}">@csrf @method('DELETE')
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

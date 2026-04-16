<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl">Tambah Alat</h2></x-slot>
<div class="py-12 max-w-3xl mx-auto"><form method="POST" action="{{ route('admin.tools.store') }}" class="bg-white p-6 rounded-lg shadow">@csrf
<div class="space-y-3">
<input name="name" class="w-full rounded-md border-gray-300" placeholder="Nama alat">
<select name="category_id" class="w-full rounded-md border-gray-300">@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select>
<input name="stock" type="number" min="0" class="w-full rounded-md border-gray-300" placeholder="Stok">
<textarea name="description" class="w-full rounded-md border-gray-300" placeholder="Deskripsi"></textarea>
</div><button class="mt-4 rounded-md bg-blue-600 px-4 py-2 text-white">Simpan</button></form></div></x-app-layout>

<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl">Tambah Kategori</h2></x-slot>
<div class="py-12 max-w-3xl mx-auto"><form method="POST" action="{{ route('admin.categories.store') }}" class="bg-white p-6 rounded-lg shadow">@csrf
<input name="name" class="w-full rounded-md border-gray-300" placeholder="Nama kategori">
<button class="mt-4 rounded-md bg-blue-600 px-4 py-2 text-white">Simpan</button></form></div></x-app-layout>

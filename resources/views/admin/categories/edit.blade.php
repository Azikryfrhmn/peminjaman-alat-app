<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl">Edit Kategori</h2></x-slot>
<div class="py-12 max-w-3xl mx-auto"><form method="POST" action="{{ route('admin.categories.update', $category) }}" class="bg-white p-6 rounded-lg shadow">@csrf @method('PUT')
<input name="name" value="{{ $category->name }}" class="w-full rounded-md border-gray-300">
<button class="mt-4 rounded-md bg-blue-600 px-4 py-2 text-white">Update</button></form></div></x-app-layout>

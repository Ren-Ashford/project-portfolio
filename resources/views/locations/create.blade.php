<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Tambah Lokasi</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-8">
        <form action="{{ route('locations.store') }}" method="POST">@csrf
            <div class="mb-4"><label>Nama Lokasi</label><input type="text" name="name" required class="w-full rounded-lg border-gray-300"></div>
            <div class="mb-4"><label>Deskripsi</label><textarea name="description" class="w-full rounded-lg border-gray-300"></textarea></div>
            <button type="submit" class="bg-indigo-600 text-white py-2 px-6 rounded-lg">Simpan</button>
        </form>
    </div></div></div>
</x-app-layout>
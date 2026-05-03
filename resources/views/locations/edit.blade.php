<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Lokasi</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-8">
        <form action="{{ route('locations.update', $location) }}" method="POST">@csrf @method('PUT')
            <div class="mb-4"><label>Nama Lokasi</label><input type="text" name="name" value="{{ $location->name }}" required class="w-full rounded-lg border-gray-300"></div>
            <div class="mb-4"><label>Deskripsi</label><textarea name="description" class="w-full rounded-lg border-gray-300">{{ $location->description }}</textarea></div>
            <button type="submit" class="bg-amber-500 text-white py-2 px-6 rounded-lg">Perbarui</button>
        </form>
    </div></div></div>
</x-app-layout>
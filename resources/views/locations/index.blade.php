<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Master Data Lokasi</h2>
            <a href="{{ route('locations.create') }}" class="bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg shadow-md">+ Tambah Lokasi</a>
        </div>
    </x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))<div class="mb-4 p-4 bg-green-100 text-green-700">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="mb-4 p-4 bg-red-100 text-red-700">{{ session('error') }}</div>@endif
        <div class="bg-white shadow-xl sm:rounded-lg p-6">
            <table class="w-full text-sm text-left"><thead class="text-xs bg-gray-50 border-b"><tr><th class="px-6 py-3">Nama Lokasi</th><th class="px-6 py-3">Deskripsi</th><th class="px-6 py-3">Aksi</th></tr></thead>
            <tbody>
                @forelse($locations as $location)
                <tr class="border-b"><td class="px-6 py-4">{{$location->name}}</td><td class="px-6 py-4">{{$location->description}}</td>
                <td class="px-6 py-4 flex space-x-2">
                    <a href="{{ route('locations.edit', $location) }}" class="text-amber-600">Edit</a>
                    <form action="{{ route('locations.destroy', $location) }}" method="POST" class="delete-form">@csrf @method('DELETE')<button type="submit" class="text-red-600">Hapus</button></form>
                </td></tr>
                @empty <tr><td colspan="3" class="px-6 py-4 text-center">Data kosong</td></tr> @endforelse
            </tbody></table>
        </div>
    </div></div>
</x-app-layout>
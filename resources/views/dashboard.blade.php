<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <!-- Card 1 -->
                <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl shadow-lg overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center text-white">
                            <div class="p-3 rounded-full bg-white bg-opacity-20">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-blue-100 uppercase tracking-wide">Total Barang</p>
                                <p class="text-3xl font-semibold">{{ $totalItems }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="bg-gradient-to-br from-emerald-400 to-green-600 rounded-xl shadow-lg overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center text-white">
                            <div class="p-3 rounded-full bg-white bg-opacity-20">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-green-100 uppercase tracking-wide">Kategori</p>
                                <p class="text-3xl font-semibold">{{ $totalCategories }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="bg-gradient-to-br from-amber-400 to-orange-500 rounded-xl shadow-lg overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center text-white">
                            <div class="p-3 rounded-full bg-white bg-opacity-20">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-orange-100 uppercase tracking-wide">Lokasi Lab</p>
                                <p class="text-3xl font-semibold">{{ $totalLocations }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="bg-gradient-to-br from-rose-500 to-red-600 rounded-xl shadow-lg overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center text-white">
                            <div class="p-3 rounded-full bg-white bg-opacity-20">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-red-100 uppercase tracking-wide">Dipinjam</p>
                                <p class="text-3xl font-semibold">{{ $activeLoans }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 border-b border-gray-200">
                    <h3 class="text-lg font-bold mb-4 text-gray-700">Barang Masuk Terbaru</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Kode Barang</th>
                                    <th scope="col" class="px-6 py-3">Nama Barang</th>
                                    <th scope="col" class="px-6 py-3">Kategori</th>
                                    <th scope="col" class="px-6 py-3">Lokasi</th>
                                    <th scope="col" class="px-6 py-3 text-center">Jumlah</th>
                                    <th scope="col" class="px-6 py-3 text-center">Kondisi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($items as $item)
                                    <tr class="bg-white border-b hover:bg-gray-50 transition duration-150">
                                        <td class="px-6 py-4 font-medium text-gray-900">{{ $item->item_code }}</td>
                                        <td class="px-6 py-4">{{ $item->name }}</td>
                                        <td class="px-6 py-4">{{ $item->category->name ?? '-' }}</td>
                                        <td class="px-6 py-4">{{ $item->location->name ?? '-' }}</td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full font-bold">{{ $item->quantity }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if($item->condition == 'baik')
                                                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full uppercase">Baik</span>
                                            @elseif($item->condition == 'rusak ringan')
                                                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-semibold rounded-full uppercase">Rusak Ringan</span>
                                            @elseif($item->condition == 'rusak berat')
                                                <span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full uppercase">Rusak Berat</span>
                                            @else
                                                <span class="px-2 py-1 bg-gray-100 text-gray-800 text-xs font-semibold rounded-full uppercase">Hilang</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada data barang.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

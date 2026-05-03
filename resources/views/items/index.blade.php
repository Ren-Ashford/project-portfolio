<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Barang
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6 text-gray-900 border-b border-gray-100">
                    @if(session('success'))
                        <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                            {{ session('error') }}
                        </div>
                    @endif
                    
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                        <div>
                            <h3 class="text-2xl font-black text-gray-800 tracking-tight">Katalog Aset Lab SIJA</h3>
                            <p class="text-gray-500 text-sm mt-1">Kelola dan pantau seluruh inventaris dengan mudah.</p>
                        </div>
                        @hasrole('admin')
                        <a href="{{ route('items.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-5 rounded-lg shadow-md transition duration-200 ease-in-out transform hover:-translate-y-0.5 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Tambah Barang
                        </a>
                        @endhasrole
                    </div>
                </div>
            </div>

            <!-- Bento Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($items as $item)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 group flex flex-col relative">
                        
                        <!-- Image Section (Aspect Ratio) -->
                        <div class="aspect-[4/3] bg-gray-50 relative overflow-hidden border-b border-gray-100">
                            @if($item->image)
                                <img src="{{ Storage::url($item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-gray-300 bg-gray-50">
                                    <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <span class="text-xs font-semibold tracking-wider uppercase">Tanpa Gambar</span>
                                </div>
                            @endif
                            
                            <!-- Badges Overlay -->
                            <div class="absolute top-3 inset-x-3 flex justify-between items-start">
                                <span class="px-2.5 py-1 bg-white/90 backdrop-blur-sm text-gray-800 text-xs font-bold rounded-md shadow-sm ring-1 ring-black/5">
                                    {{ $item->item_code }}
                                </span>
                                
                                @if($item->condition == 'baik')
                                    <span class="px-2.5 py-1 bg-emerald-500 text-white text-xs font-bold rounded-md shadow-sm">Baik</span>
                                @elseif($item->condition == 'rusak ringan')
                                    <span class="px-2.5 py-1 bg-amber-500 text-white text-xs font-bold rounded-md shadow-sm">Rusak Ringan</span>
                                @elseif($item->condition == 'rusak berat')
                                    <span class="px-2.5 py-1 bg-red-500 text-white text-xs font-bold rounded-md shadow-sm">Rusak Berat</span>
                                @else
                                    <span class="px-2.5 py-1 bg-gray-500 text-white text-xs font-bold rounded-md shadow-sm">Hilang</span>
                                @endif
                            </div>
                        </div>

                        <!-- Content Section -->
                        <div class="p-5 flex-grow flex flex-col">
                            <div class="text-[10px] font-bold tracking-widest text-indigo-500 mb-1.5 uppercase">{{ $item->category->name ?? 'Uncategorized' }}</div>
                            <h4 class="text-lg font-bold text-gray-900 mb-3 leading-snug line-clamp-2" title="{{ $item->name }}">{{ $item->name }}</h4>
                            
                            <div class="mt-auto pt-4 flex items-center justify-between border-t border-gray-50">
                                <div>
                                    <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider block mb-0.5">Stok Tersedia</span>
                                    <div class="flex items-baseline gap-1">
                                        <span class="text-2xl font-black {{ $item->quantity > 0 ? 'text-indigo-600' : 'text-red-500' }} leading-none">{{ $item->quantity }}</span>
                                        <span class="text-xs text-gray-500 font-medium">unit</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider block mb-1">Lokasi</span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-gray-100 text-gray-700">
                                        {{ $item->location->name ?? '-' }}
                                    </span>
                                </div>
                            </div>

                            @hasrole('admin')
                            <div class="mt-5 flex gap-2">
                                <a href="{{ route('items.edit', $item) }}" class="flex-1 bg-amber-50 hover:bg-amber-100 text-amber-700 text-center py-2 rounded-md text-sm font-bold transition-colors">
                                    Edit
                                </a>
                                <form action="{{ route('items.destroy', $item) }}" method="POST" class="flex-1 delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-700 text-center py-2 rounded-md text-sm font-bold transition-colors">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                            @endhasrole
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-2xl p-16 text-center border border-gray-200 border-dashed">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 mb-4">
                            <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">Belum ada barang</h3>
                        <p class="mt-2 text-sm text-gray-500 max-w-sm mx-auto">Mulai tambahkan aset ke dalam sistem untuk memantau inventaris lab Anda.</p>
                        @hasrole('admin')
                        <a href="{{ route('items.create') }}" class="mt-6 inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                            Tambah Barang Pertama
                        </a>
                        @endhasrole
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-10">
                {{ $items->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

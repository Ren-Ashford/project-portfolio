<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Pinjam Barang Baru
        </h2>
    </x-slot>
    
    <div class="py-12" x-data="{ 
        selectedItem: null, 
        selectedItemName: '', 
        selectedItemMax: 1,
        selectedItemDesc: '',
        selectedCategoryDesc: '',
        selectedLocationDesc: '',
        searchQuery: '',
        filterCategory: ''
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('loans.store') }}" method="POST" class="flex flex-col lg:flex-row gap-8">
                @csrf
                
                <!-- Kiri: Grid Pemilihan Barang -->
                <div class="w-full lg:w-2/3">
                    <div class="bg-white shadow-sm sm:rounded-2xl p-6 lg:p-8 border border-gray-100">
                        <div class="mb-6">
                            <h3 class="text-xl font-black text-gray-900 tracking-tight">Pilih Barang</h3>
                            <p class="text-sm text-gray-500 mt-1">Klik salah satu kartu barang di bawah ini untuk memilih aset yang ingin dipinjam.</p>
                        </div>
                        
                        @if(session('error'))
                            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl flex items-center shadow-sm">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                <span class="font-medium">{{ session('error') }}</span>
                            </div>
                        @endif

                        <!-- Filter & Search Bar -->
                        <div class="mb-6 flex flex-col sm:flex-row gap-4">
                            <div class="flex-1 relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </div>
                                <input type="text" x-model="searchQuery" class="block w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl leading-5 bg-gray-50 focus:bg-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-colors" placeholder="Cari nama barang atau kode aset...">
                            </div>
                            <div class="sm:w-1/3">
                                <select x-model="filterCategory" class="block w-full py-2.5 pl-3 pr-10 border border-gray-300 bg-gray-50 focus:bg-white rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-colors">
                                    <option value="">Semua Kategori</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <input type="hidden" name="item_id" x-model="selectedItem" required>
                        
                        <!-- Grid Container with custom scrollbar -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5 max-h-[650px] overflow-y-auto pr-2 pb-4 
                                    scrollbar-thin scrollbar-thumb-gray-200 scrollbar-track-transparent">
                            
                            @forelse($items as $item)
                            <div 
                                x-show="(searchQuery === '' || '{{ strtolower(addslashes($item->name . ' ' . $item->item_code)) }}'.includes(searchQuery.toLowerCase())) && (filterCategory === '' || filterCategory == '{{ $item->category_id }}')"
                                x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 transform scale-95"
                                x-transition:enter-end="opacity-100 transform scale-100"
                                @click="if(selectedItem === {{ $item->id }}) { selectedItem = null; selectedItemName = ''; selectedItemMax = 1; selectedItemDesc = ''; selectedCategoryDesc = ''; selectedLocationDesc = ''; } else { selectedItem = {{ $item->id }}; selectedItemName = '{{ addslashes($item->name) }}'; selectedItemMax = {{ $item->quantity }}; selectedItemDesc = '{{ addslashes(str_replace(PHP_EOL, ' ', (string)($item->description ?? ''))) }}'; selectedCategoryDesc = '{{ addslashes(str_replace(PHP_EOL, ' ', (string)($item->category->description ?? ''))) }}'; selectedLocationDesc = '{{ addslashes(str_replace(PHP_EOL, ' ', (string)($item->location->description ?? ''))) }}'; }"
                                :class="{
                                    'ring-2 ring-indigo-500 border-indigo-500 shadow-md transform -translate-y-1 bg-indigo-50/10': selectedItem === {{ $item->id }}, 
                                    'border-gray-200 hover:border-indigo-300 hover:shadow-md hover:-translate-y-0.5': selectedItem !== {{ $item->id }}
                                }"
                                class="cursor-pointer bg-white rounded-2xl border transition-all duration-300 ease-out overflow-hidden group relative flex flex-col">
                                
                                <!-- Checkmark Overlay (Active state) -->
                                <div x-show="selectedItem === {{ $item->id }}" 
                                     class="absolute top-2 left-2 z-10 bg-indigo-600 text-white p-1 rounded-full shadow-md"
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 scale-50"
                                     x-transition:enter-end="opacity-100 scale-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>

                                <div class="aspect-[4/3] bg-gray-50 relative border-b border-gray-100 overflow-hidden">
                                    @if($item->image)
                                        <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center text-gray-300 group-hover:text-indigo-200 transition-colors">
                                            <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            <span class="text-[10px] font-bold uppercase tracking-widest">No Image</span>
                                        </div>
                                    @endif
                                    
                                    <div class="absolute top-2 right-2 px-2.5 py-1 bg-white/95 backdrop-blur-sm rounded-lg text-xs font-black text-gray-800 shadow-sm border border-gray-100/50">
                                        Stok: {{ $item->quantity }}
                                    </div>
                                </div>
                                
                                <div class="p-4 flex-grow flex flex-col justify-between">
                                    <div>
                                        <div class="text-[10px] text-indigo-500 font-bold uppercase tracking-widest mb-1">{{ $item->item_code }}</div>
                                        <div class="font-bold text-gray-900 text-sm leading-snug line-clamp-2" title="{{ $item->name }}">{{ $item->name }}</div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="col-span-full py-12 text-center text-gray-500 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                                Tidak ada barang yang tersedia untuk dipinjam saat ini.
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Kanan: Form Peminjaman -->
                <div class="w-full lg:w-1/3">
                    <div class="bg-white shadow-sm sm:rounded-2xl p-6 lg:p-8 border border-gray-100 sticky top-6">
                        <h3 class="text-xl font-black text-gray-900 mb-6 border-b border-gray-100 pb-4">Detail Peminjaman</h3>
                        
                        <div class="mb-6 bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl p-5 border border-gray-200 shadow-inner">
                            <span class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Barang Terpilih</span>
                            <div class="font-black text-lg text-gray-800 leading-tight" 
                                 x-text="selectedItemName || 'Belum ada barang dipilih'"
                                 :class="{'text-indigo-600': selectedItem}">
                            </div>
                            
                            <template x-if="selectedItem">
                                <div class="mt-4 space-y-3 pt-4 border-t border-gray-200">
                                    <div x-show="selectedItemDesc">
                                        <span class="text-xs font-bold text-gray-500 uppercase">Spesifikasi/Deskripsi:</span>
                                        <p class="text-sm text-gray-700 mt-0.5" x-text="selectedItemDesc"></p>
                                    </div>
                                    <div x-show="selectedCategoryDesc">
                                        <span class="text-xs font-bold text-gray-500 uppercase">Info Kategori:</span>
                                        <p class="text-sm text-gray-700 mt-0.5" x-text="selectedCategoryDesc"></p>
                                    </div>
                                    <div x-show="selectedLocationDesc">
                                        <span class="text-xs font-bold text-gray-500 uppercase">Info Lokasi:</span>
                                        <p class="text-sm text-gray-700 mt-0.5" x-text="selectedLocationDesc"></p>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Jumlah Pinjam</label>
                                <div class="relative">
                                    <input type="number" name="quantity" min="1" :max="selectedItemMax" value="1" required 
                                           class="block w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors shadow-sm sm:text-sm px-4 py-3">
                                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                        <span class="text-xs font-semibold text-gray-400">Unit</span>
                                    </div>
                                </div>
                                <p class="text-xs font-medium text-gray-500 mt-2 flex items-center">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Maksimal pinjam: <span x-text="selectedItemMax" class="ml-1 font-bold text-gray-700"></span>
                                </p>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Batas Waktu Pengembalian</label>
                                <input type="datetime-local" name="return_date" required 
                                       class="block w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors shadow-sm sm:text-sm px-4 py-3">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Catatan <span class="font-normal text-gray-400">(Opsional)</span></label>
                                <textarea name="notes" rows="3" 
                                          class="block w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors shadow-sm sm:text-sm px-4 py-3 resize-none" 
                                          placeholder="Tuliskan tujuan peminjaman..."></textarea>
                            </div>
                        </div>

                        <button type="submit" 
                                :disabled="!selectedItem" 
                                class="mt-8 w-full flex justify-center items-center gap-2 bg-indigo-600 hover:bg-indigo-700 disabled:bg-gray-300 disabled:text-gray-500 disabled:cursor-not-allowed disabled:shadow-none text-white font-bold py-3.5 px-6 rounded-xl transition-all shadow-lg hover:shadow-indigo-500/30 active:transform active:scale-[0.98]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Ajukan Peminjaman
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Inject custom scrollbar CSS -->
    <style>
        .scrollbar-thin::-webkit-scrollbar { width: 6px; }
        .scrollbar-thin::-webkit-scrollbar-track { background: transparent; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background-color: #e5e7eb; border-radius: 20px; }
    </style>
</x-app-layout>
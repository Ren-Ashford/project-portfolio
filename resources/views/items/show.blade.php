<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Barang: {{ $item->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-8">
                    <!-- Flash Messages -->
                    @if(session('success'))
                        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Item Details -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Barang</h3>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Kode Barang</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $item->item_code }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Nama Barang</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $item->name }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Kategori</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $item->category->name ?? '-' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Lokasi</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $item->location->name ?? '-' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Merek</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $item->brand ?? '-' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Jumlah</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $item->quantity }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Kondisi</label>
                                    <p class="mt-1 text-sm text-gray-900">
                                        @if($item->condition == 'baik')
                                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full uppercase">Baik</span>
                                        @elseif($item->condition == 'rusak ringan')
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-semibold rounded-full uppercase">Rusak Ringan</span>
                                        @elseif($item->condition == 'rusak berat')
                                            <span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full uppercase">Rusak Berat</span>
                                        @else
                                            <span class="px-2 py-1 bg-gray-100 text-gray-800 text-xs font-semibold rounded-full uppercase">Hilang</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Specifications -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Spesifikasi</h3>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                @if($item->spesifikasi)
                                    <p class="text-sm text-gray-700 whitespace-pre-line">{{ $item->spesifikasi }}</p>
                                @else
                                    <p class="text-sm text-gray-500 italic">Tidak ada spesifikasi yang tercatat.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Transactions History -->
                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Riwayat Transaksi</h3>
                        @if($item->transactions->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm text-left text-gray-500">
                                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                        <tr>
                                            <th scope="col" class="px-6 py-3">Tanggal</th>
                                            <th scope="col" class="px-6 py-3">Tipe</th>
                                            <th scope="col" class="px-6 py-3">Jumlah</th>
                                            <th scope="col" class="px-6 py-3">User</th>
                                            <th scope="col" class="px-6 py-3">Catatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($item->transactions as $transaction)
                                            <tr class="bg-white border-b hover:bg-gray-50">
                                                <td class="px-6 py-4">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                                <td class="px-6 py-4">
                                                    @if($transaction->type == 'in')
                                                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">Masuk</span>
                                                    @else
                                                        <span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full">Keluar</span>
                                                    @endif
                                                </td>
                                                <td class="px-6 py-4">{{ $transaction->quantity }}</td>
                                                <td class="px-6 py-4">{{ $transaction->user->name ?? '-' }}</td>
                                                <td class="px-6 py-4">{{ $transaction->notes ?? '-' }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-sm text-gray-500 italic">Belum ada riwayat transaksi untuk barang ini.</p>
                        @endif
                    </div>

                    <!-- Loans History -->
                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Riwayat Peminjaman</h3>
                        @if($item->loans->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm text-left text-gray-500">
                                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                        <tr>
                                            <th scope="col" class="px-6 py-3">Tanggal Pinjam</th>
                                            <th scope="col" class="px-6 py-3">Tanggal Kembali</th>
                                            <th scope="col" class="px-6 py-3">Status</th>
                                            <th scope="col" class="px-6 py-3">Peminjam</th>
                                            <th scope="col" class="px-6 py-3">Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($item->loans as $loan)
                                            <tr class="bg-white border-b hover:bg-gray-50">
                                                <td class="px-6 py-4">{{ $loan->borrow_date->format('d/m/Y') }}</td>
                                                <td class="px-6 py-4">{{ $loan->return_date ? $loan->return_date->format('d/m/Y') : '-' }}</td>
                                                <td class="px-6 py-4">
                                                    @if($loan->status == 'borrowed')
                                                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">Dipinjam</span>
                                                    @elseif($loan->status == 'returned')
                                                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">Dikembalikan</span>
                                                    @else
                                                        <span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full">Terlambat</span>
                                                    @endif
                                                </td>
                                                <td class="px-6 py-4">{{ $loan->user->name ?? '-' }}</td>
                                                <td class="px-6 py-4">{{ $loan->quantity }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-sm text-gray-500 italic">Belum ada riwayat peminjaman untuk barang ini.</p>
                        @endif
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-8 flex justify-end space-x-3">
                        <a href="{{ route('items.index') }}" class="text-gray-600 hover:text-gray-900 font-medium">Kembali ke Daftar</a>
                        @hasrole('admin')
                        <a href="{{ route('items.edit', $item) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded shadow">
                            Edit Barang
                        </a>
                        @endhasrole
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

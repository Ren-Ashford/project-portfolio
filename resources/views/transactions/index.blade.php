<x-app-layout>
    <x-slot name="header"><div class="flex justify-between items-center"><h2 class="font-semibold text-xl text-gray-800">Transaksi Barang</h2><a href="{{ route('transactions.create') }}" class="bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg shadow-md">+ Catat Transaksi</a></div></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))<div class="mb-4 p-4 bg-green-100 text-green-700">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="mb-4 p-4 bg-red-100 text-red-700">{{ session('error') }}</div>@endif
        
        <div class="mb-6 bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <form action="{{ route('transactions.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang atau user..." class="w-full border-gray-300 rounded-lg">
                </div>
                <div class="sm:w-64">
                    <select name="category" class="w-full border-gray-300 rounded-lg">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-lg">Filter</button>
                @if(request()->hasAny(['search', 'category']))
                    <a href="{{ route('transactions.index') }}" class="bg-red-100 text-red-600 px-6 py-2 rounded-lg text-center flex items-center">Reset</a>
                @endif
            </form>
        </div>

        <div class="bg-white shadow-xl sm:rounded-lg p-6">
            <table class="w-full text-sm text-left"><thead class="text-xs bg-gray-50 border-b"><tr><th class="px-6 py-3">Tanggal</th><th class="px-6 py-3">Barang</th><th class="px-6 py-3">Tipe</th><th class="px-6 py-3">Jumlah</th><th class="px-6 py-3">User</th><th class="px-6 py-3">Aksi</th></tr></thead>
            <tbody>
                @forelse($transactions as $t)
                <tr class="border-b"><td class="px-6 py-4">{{$t->transaction_date}}</td><td class="px-6 py-4">{{$t->item->name ?? '-'}}</td>
                <td class="px-6 py-4">
                    @if($t->type == 'in')<span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-bold">Masuk</span>
                    @else<span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-bold">Keluar</span>@endif
                </td><td class="px-6 py-4">{{$t->quantity}}</td><td class="px-6 py-4">{{$t->user->name ?? '-'}}</td>
                <td class="px-6 py-4 flex space-x-2">
                    <form action="{{ route('transactions.destroy', $t) }}" method="POST" class="delete-form">@csrf @method('DELETE')<button type="submit" class="text-red-600">Hapus</button></form>
                </td></tr>
                @empty <tr><td colspan="6" class="px-6 py-4 text-center">Data kosong</td></tr> @endforelse
            </tbody></table>
        </div>
    </div></div>
</x-app-layout>
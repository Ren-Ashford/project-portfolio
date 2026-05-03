<x-app-layout>
    <x-slot name="header"><div class="flex justify-between items-center"><h2 class="font-semibold text-xl text-gray-800">Peminjaman Barang</h2><a href="{{ route('loans.create') }}" class="bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg shadow-md">+ Pinjam Barang</a></div></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))<div class="mb-4 p-4 bg-green-100 text-green-700">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="mb-4 p-4 bg-red-100 text-red-700">{{ session('error') }}</div>@endif
        <div class="bg-white shadow-xl sm:rounded-lg p-6">
            <table class="w-full text-sm text-left"><thead class="text-xs bg-gray-50 border-b"><tr><th class="px-6 py-3">Peminjam</th><th class="px-6 py-3">Barang</th><th class="px-6 py-3">Jml</th><th class="px-6 py-3">Tgl Pinjam</th><th class="px-6 py-3">Batas Kembali</th><th class="px-6 py-3">Status</th><th class="px-6 py-3">Aksi</th></tr></thead>
            <tbody>
                @forelse($loans as $l)
                <tr class="border-b"><td class="px-6 py-4">{{$l->user->name ?? '-'}}</td><td class="px-6 py-4">{{$l->item->name ?? '-'}}</td><td class="px-6 py-4">{{$l->quantity}}</td><td class="px-6 py-4">{{\Carbon\Carbon::parse($l->borrow_date)->format('d-M-Y H:i')}}</td><td class="px-6 py-4">{{\Carbon\Carbon::parse($l->return_date)->format('d-M-Y H:i')}}</td>
                <td class="px-6 py-4">
                    @if($l->status == 'borrowed')<span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs font-bold">Dipinjam</span>
                    @elseif($l->status == 'returned')<span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-bold">Dikembalikan</span>
                    @else<span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-bold">Terlambat</span>@endif
                </td>
                <td class="px-6 py-4 flex space-x-2">
                    <a href="{{ route('loans.edit', $l) }}" class="text-amber-600">Update Status</a>
                    <form action="{{ route('loans.destroy', $l) }}" method="POST" class="delete-form">@csrf @method('DELETE')<button type="submit" class="text-red-600">Hapus</button></form>
                </td></tr>
                @empty <tr><td colspan="7" class="px-6 py-4 text-center">Data kosong</td></tr> @endforelse
            </tbody></table>
        </div>
    </div></div>
</x-app-layout>
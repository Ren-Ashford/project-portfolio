<?php
$viewsDir = __DIR__ . '/resources/views';

function ensureDir($dir) {
    if (!is_dir($dir)) mkdir($dir, 0755, true);
}

// TRANSACTIONS
ensureDir("$viewsDir/transactions");
file_put_contents("$viewsDir/transactions/index.blade.php", <<<BLADE
<x-app-layout>
    <x-slot name="header"><div class="flex justify-between items-center"><h2 class="font-semibold text-xl text-gray-800">Transaksi Barang</h2><a href="{{ route('transactions.create') }}" class="bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg shadow-md">+ Catat Transaksi</a></div></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))<div class="mb-4 p-4 bg-green-100 text-green-700">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="mb-4 p-4 bg-red-100 text-red-700">{{ session('error') }}</div>@endif
        <div class="bg-white shadow-xl sm:rounded-lg p-6">
            <table class="w-full text-sm text-left"><thead class="text-xs bg-gray-50 border-b"><tr><th class="px-6 py-3">Tanggal</th><th class="px-6 py-3">Barang</th><th class="px-6 py-3">Tipe</th><th class="px-6 py-3">Jumlah</th><th class="px-6 py-3">User</th><th class="px-6 py-3">Aksi</th></tr></thead>
            <tbody>
                @forelse(\$transactions as \$t)
                <tr class="border-b"><td class="px-6 py-4">{{\$t->transaction_date}}</td><td class="px-6 py-4">{{\$t->item->name ?? '-'}}</td>
                <td class="px-6 py-4">
                    @if(\$t->type == 'in')<span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-bold">Masuk</span>
                    @else<span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-bold">Keluar</span>@endif
                </td><td class="px-6 py-4">{{\$t->quantity}}</td><td class="px-6 py-4">{{\$t->user->name ?? '-'}}</td>
                <td class="px-6 py-4 flex space-x-2">
                    <form action="{{ route('transactions.destroy', \$t) }}" method="POST">@csrf @method('DELETE')<button type="submit" class="text-red-600">Hapus</button></form>
                </td></tr>
                @empty <tr><td colspan="6" class="px-6 py-4 text-center">Data kosong</td></tr> @endforelse
            </tbody></table>
        </div>
    </div></div>
</x-app-layout>
BLADE
);

file_put_contents("$viewsDir/transactions/create.blade.php", <<<BLADE
<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Catat Transaksi</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-8">
        @if(session('error'))<div class="mb-4 p-4 bg-red-100 text-red-700">{{ session('error') }}</div>@endif
        <form action="{{ route('transactions.store') }}" method="POST">@csrf
            <div class="mb-4"><label>Barang</label><select name="item_id" required class="w-full rounded border-gray-300">@foreach(\$items as \$item)<option value="{{\$item->id}}">{{\$item->item_code}} - {{\$item->name}} (Stok: {{\$item->quantity}})</option>@endforeach</select></div>
            <div class="mb-4"><label>Tipe Transaksi</label><select name="type" required class="w-full rounded border-gray-300"><option value="in">Barang Masuk</option><option value="out">Barang Keluar</option></select></div>
            <div class="mb-4"><label>Jumlah</label><input type="number" name="quantity" min="1" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4"><label>Tanggal</label><input type="date" name="transaction_date" required class="w-full rounded border-gray-300" value="{{ date('Y-m-d') }}"></div>
            <div class="mb-4"><label>Deskripsi (Opsional)</label><textarea name="description" class="w-full rounded border-gray-300"></textarea></div>
            <button type="submit" class="bg-indigo-600 text-white py-2 px-6 rounded">Simpan</button>
        </form>
    </div></div></div>
</x-app-layout>
BLADE
);

// LOANS
ensureDir("$viewsDir/loans");
file_put_contents("$viewsDir/loans/index.blade.php", <<<BLADE
<x-app-layout>
    <x-slot name="header"><div class="flex justify-between items-center"><h2 class="font-semibold text-xl text-gray-800">Peminjaman Barang</h2><a href="{{ route('loans.create') }}" class="bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg shadow-md">+ Pinjam Barang</a></div></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))<div class="mb-4 p-4 bg-green-100 text-green-700">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="mb-4 p-4 bg-red-100 text-red-700">{{ session('error') }}</div>@endif
        <div class="bg-white shadow-xl sm:rounded-lg p-6">
            <table class="w-full text-sm text-left"><thead class="text-xs bg-gray-50 border-b"><tr><th class="px-6 py-3">Peminjam</th><th class="px-6 py-3">Barang</th><th class="px-6 py-3">Jml</th><th class="px-6 py-3">Tgl Pinjam</th><th class="px-6 py-3">Batas Kembali</th><th class="px-6 py-3">Status</th><th class="px-6 py-3">Aksi</th></tr></thead>
            <tbody>
                @forelse(\$loans as \$l)
                <tr class="border-b"><td class="px-6 py-4">{{\$l->user->name ?? '-'}}</td><td class="px-6 py-4">{{\$l->item->name ?? '-'}}</td><td class="px-6 py-4">{{\$l->quantity}}</td><td class="px-6 py-4">{{\$l->borrow_date}}</td><td class="px-6 py-4">{{\$l->return_date}}</td>
                <td class="px-6 py-4">
                    @if(\$l->status == 'borrowed')<span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs font-bold">Dipinjam</span>
                    @elseif(\$l->status == 'returned')<span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-bold">Dikembalikan</span>
                    @else<span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-bold">Terlambat</span>@endif
                </td>
                <td class="px-6 py-4 flex space-x-2">
                    <a href="{{ route('loans.edit', \$l) }}" class="text-amber-600">Update Status</a>
                    <form action="{{ route('loans.destroy', \$l) }}" method="POST">@csrf @method('DELETE')<button type="submit" class="text-red-600">Hapus</button></form>
                </td></tr>
                @empty <tr><td colspan="7" class="px-6 py-4 text-center">Data kosong</td></tr> @endforelse
            </tbody></table>
        </div>
    </div></div>
</x-app-layout>
BLADE
);

file_put_contents("$viewsDir/loans/create.blade.php", <<<BLADE
<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Pinjam Barang</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-8">
        @if(session('error'))<div class="mb-4 p-4 bg-red-100 text-red-700">{{ session('error') }}</div>@endif
        <form action="{{ route('loans.store') }}" method="POST">@csrf
            <div class="mb-4"><label>Barang (Hanya yang memiliki stok)</label><select name="item_id" required class="w-full rounded border-gray-300">@foreach(\$items as \$item)<option value="{{\$item->id}}">{{\$item->item_code}} - {{\$item->name}} (Tersedia: {{\$item->quantity}})</option>@endforeach</select></div>
            <div class="mb-4"><label>Jumlah Pinjam</label><input type="number" name="quantity" min="1" value="1" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4"><label>Tanggal Pinjam</label><input type="date" name="borrow_date" required class="w-full rounded border-gray-300" value="{{ date('Y-m-d') }}"></div>
            <div class="mb-4"><label>Batas Tanggal Kembali</label><input type="date" name="return_date" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4"><label>Catatan (Opsional)</label><textarea name="notes" class="w-full rounded border-gray-300"></textarea></div>
            <button type="submit" class="bg-indigo-600 text-white py-2 px-6 rounded">Simpan</button>
        </form>
    </div></div></div>
</x-app-layout>
BLADE
);

file_put_contents("$viewsDir/loans/edit.blade.php", <<<BLADE
<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Update Peminjaman</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-8">
        <form action="{{ route('loans.update', \$loan) }}" method="POST">@csrf @method('PUT')
            <div class="mb-4"><label>Status Pengembalian</label>
                <select name="status" class="w-full rounded border-gray-300" required>
                    <option value="borrowed" {{\$loan->status == 'borrowed' ? 'selected' : ''}}>Sedang Dipinjam</option>
                    <option value="returned" {{\$loan->status == 'returned' ? 'selected' : ''}}>Dikembalikan</option>
                    <option value="overdue" {{\$loan->status == 'overdue' ? 'selected' : ''}}>Terlambat</option>
                </select>
            </div>
            <div class="mb-4"><label>Tanggal Dikembalikan (Isi jika status Dikembalikan)</label>
                <input type="date" name="returned_at" value="{{\$loan->returned_at}}" class="w-full rounded border-gray-300">
            </div>
            <button type="submit" class="bg-amber-500 text-white py-2 px-6 rounded">Update Status</button>
        </form>
    </div></div></div>
</x-app-layout>
BLADE
);

echo "Transactions and Loans views generated!";
?>

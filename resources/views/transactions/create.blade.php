<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Catat Transaksi</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-8">
        @if(session('error'))<div class="mb-4 p-4 bg-red-100 text-red-700">{{ session('error') }}</div>@endif
        <form action="{{ route('transactions.store') }}" method="POST">@csrf
            <div class="mb-4"><label>Barang</label><select name="item_id" required class="w-full rounded border-gray-300">@foreach($items as $item)<option value="{{$item->id}}">{{$item->item_code}} - {{$item->name}} (Stok: {{$item->quantity}})</option>@endforeach</select></div>
            <div class="mb-4"><label>Tipe Transaksi</label><select name="type" required class="w-full rounded border-gray-300"><option value="in">Barang Masuk</option><option value="out">Barang Keluar</option></select></div>
            <div class="mb-4"><label>Jumlah</label><input type="number" name="quantity" min="1" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4"><label>Tanggal</label><input type="date" name="transaction_date" required class="w-full rounded border-gray-300" value="{{ date('Y-m-d') }}"></div>
            <div class="mb-4"><label>Deskripsi (Opsional)</label><textarea name="description" class="w-full rounded border-gray-300"></textarea></div>
            <button type="submit" class="bg-indigo-600 text-white py-2 px-6 rounded">Simpan</button>
        </form>
    </div></div></div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Pinjam Barang</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-8">
        @if(session('error'))<div class="mb-4 p-4 bg-red-100 text-red-700">{{ session('error') }}</div>@endif
        <form action="{{ route('loans.store') }}" method="POST">@csrf
            <div class="mb-4"><label>Barang (Hanya yang memiliki stok)</label><select name="item_id" required class="w-full rounded border-gray-300">@foreach($items as $item)<option value="{{$item->id}}">{{$item->item_code}} - {{$item->name}} (Tersedia: {{$item->quantity}})</option>@endforeach</select></div>
            <div class="mb-4"><label>Jumlah Pinjam</label><input type="number" name="quantity" min="1" value="1" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4"><label>Batas Waktu Pengembalian (Tanggal & Jam)</label><input type="datetime-local" name="return_date" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4"><label>Catatan (Opsional)</label><textarea name="notes" class="w-full rounded border-gray-300"></textarea></div>
            <button type="submit" class="bg-indigo-600 text-white py-2 px-6 rounded">Simpan</button>
        </form>
    </div></div></div>
</x-app-layout>
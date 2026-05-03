<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Tambah Barang</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-8">
        <form action="{{ route('items.store') }}" method="POST">@csrf
            <div class="mb-4"><label>Kode Barang</label><input type="text" name="item_code" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4"><label>Nama Barang</label><input type="text" name="name" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4"><label>Kategori</label><select name="category_id" required class="w-full rounded border-gray-300">@foreach($categories as $cat)<option value="{{$cat->id}}">{{$cat->name}}</option>@endforeach</select></div>
            <div class="mb-4"><label>Lokasi</label><select name="location_id" required class="w-full rounded border-gray-300">@foreach($locations as $loc)<option value="{{$loc->id}}">{{$loc->name}}</option>@endforeach</select></div>
            <div class="mb-4"><label>Kondisi</label><select name="condition" required class="w-full rounded border-gray-300"><option value="baik">Baik</option><option value="rusak ringan">Rusak Ringan</option><option value="rusak berat">Rusak Berat</option><option value="hilang">Hilang</option></select></div>
            <div class="mb-4"><label>Jumlah</label><input type="number" name="quantity" required class="w-full rounded border-gray-300"></div>
            <button type="submit" class="bg-indigo-600 text-white py-2 px-6 rounded">Simpan</button>
        </form>
    </div></div></div>
</x-app-layout>
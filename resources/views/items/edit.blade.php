<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Barang</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-8">
        <form action="{{ route('items.update', $item) }}" method="POST" enctype="multipart/form-data">@csrf @method('PUT')
            <div class="mb-4">
                <label class="block mb-1 font-medium text-gray-700">Gambar Barang</label>
                @if($item->image)
                    <div class="mb-3"><img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="h-32 w-auto object-cover rounded shadow-md"></div>
                @endif
                <input type="file" name="image" accept="image/*" class="w-full rounded border-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>
            <div class="mb-4"><label>Kode Barang</label><input type="text" name="item_code" value="{{$item->item_code}}" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4"><label>Nama Barang</label><input type="text" name="name" value="{{$item->name}}" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4"><label>Deskripsi / Spesifikasi Lengkap</label><textarea name="description" rows="3" class="w-full rounded border-gray-300">{{$item->description}}</textarea></div>
            <div class="mb-4"><label>Kategori</label><select name="category_id" required class="w-full rounded border-gray-300">@foreach($categories as $cat)<option value="{{$cat->id}}" {{$cat->id == $item->category_id ? 'selected' : ''}}>{{$cat->name}}</option>@endforeach</select></div>
            <div class="mb-4"><label>Lokasi</label><select name="location_id" required class="w-full rounded border-gray-300">@foreach($locations as $loc)<option value="{{$loc->id}}" {{$loc->id == $item->location_id ? 'selected' : ''}}>{{$loc->name}}</option>@endforeach</select></div>
            <div class="mb-4 grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div><label class="block text-sm font-medium text-gray-700">Stok Baik</label><input type="number" name="qty_good" value="{{ old('qty_good', $item->qty_good) }}" min="0" required class="w-full rounded border-gray-300"></div>
                <div><label class="block text-sm font-medium text-gray-700">Rusak Ringan</label><input type="number" name="qty_minor_damage" value="{{ old('qty_minor_damage', $item->qty_minor_damage) }}" min="0" required class="w-full rounded border-gray-300"></div>
                <div><label class="block text-sm font-medium text-gray-700">Rusak Berat</label><input type="number" name="qty_severe_damage" value="{{ old('qty_severe_damage', $item->qty_severe_damage) }}" min="0" required class="w-full rounded border-gray-300"></div>
                <div><label class="block text-sm font-medium text-gray-700">Hilang</label><input type="number" name="qty_lost" value="{{ old('qty_lost', $item->qty_lost) }}" min="0" required class="w-full rounded border-gray-300"></div>
            </div>
            <button type="submit" class="bg-amber-500 text-white py-2 px-6 rounded">Perbarui</button>
        </form>
    </div></div></div>
</x-app-layout>
<?php
$viewsDir = __DIR__ . '/resources/views';

function ensureDir($dir) {
    if (!is_dir($dir)) mkdir($dir, 0755, true);
}

// LOCATIONS
ensureDir("$viewsDir/locations");
file_put_contents("$viewsDir/locations/index.blade.php", <<<BLADE
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Master Data Lokasi</h2>
            <a href="{{ route('locations.create') }}" class="bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg shadow-md">+ Tambah Lokasi</a>
        </div>
    </x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))<div class="mb-4 p-4 bg-green-100 text-green-700">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="mb-4 p-4 bg-red-100 text-red-700">{{ session('error') }}</div>@endif
        <div class="bg-white shadow-xl sm:rounded-lg p-6">
            <table class="w-full text-sm text-left"><thead class="text-xs bg-gray-50 border-b"><tr><th class="px-6 py-3">Nama Lokasi</th><th class="px-6 py-3">Deskripsi</th><th class="px-6 py-3">Aksi</th></tr></thead>
            <tbody>
                @forelse(\$locations as \$location)
                <tr class="border-b"><td class="px-6 py-4">{{\$location->name}}</td><td class="px-6 py-4">{{\$location->description}}</td>
                <td class="px-6 py-4 flex space-x-2">
                    <a href="{{ route('locations.edit', \$location) }}" class="text-amber-600">Edit</a>
                    <form action="{{ route('locations.destroy', \$location) }}" method="POST">@csrf @method('DELETE')<button type="submit" class="text-red-600">Hapus</button></form>
                </td></tr>
                @empty <tr><td colspan="3" class="px-6 py-4 text-center">Data kosong</td></tr> @endforelse
            </tbody></table>
        </div>
    </div></div>
</x-app-layout>
BLADE
);

file_put_contents("$viewsDir/locations/create.blade.php", <<<BLADE
<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Tambah Lokasi</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-8">
        <form action="{{ route('locations.store') }}" method="POST">@csrf
            <div class="mb-4"><label>Nama Lokasi</label><input type="text" name="name" required class="w-full rounded-lg border-gray-300"></div>
            <div class="mb-4"><label>Deskripsi</label><textarea name="description" class="w-full rounded-lg border-gray-300"></textarea></div>
            <button type="submit" class="bg-indigo-600 text-white py-2 px-6 rounded-lg">Simpan</button>
        </form>
    </div></div></div>
</x-app-layout>
BLADE
);

file_put_contents("$viewsDir/locations/edit.blade.php", <<<BLADE
<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Lokasi</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-8">
        <form action="{{ route('locations.update', \$location) }}" method="POST">@csrf @method('PUT')
            <div class="mb-4"><label>Nama Lokasi</label><input type="text" name="name" value="{{ \$location->name }}" required class="w-full rounded-lg border-gray-300"></div>
            <div class="mb-4"><label>Deskripsi</label><textarea name="description" class="w-full rounded-lg border-gray-300">{{ \$location->description }}</textarea></div>
            <button type="submit" class="bg-amber-500 text-white py-2 px-6 rounded-lg">Perbarui</button>
        </form>
    </div></div></div>
</x-app-layout>
BLADE
);

// ITEMS CREATE/EDIT
ensureDir("$viewsDir/items");
file_put_contents("$viewsDir/items/create.blade.php", <<<BLADE
<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Tambah Barang</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-8">
        <form action="{{ route('items.store') }}" method="POST">@csrf
            <div class="mb-4"><label>Kode Barang</label><input type="text" name="item_code" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4"><label>Nama Barang</label><input type="text" name="name" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4"><label>Kategori</label><select name="category_id" required class="w-full rounded border-gray-300">@foreach(\$categories as \$cat)<option value="{{\$cat->id}}">{{\$cat->name}}</option>@endforeach</select></div>
            <div class="mb-4"><label>Lokasi</label><select name="location_id" required class="w-full rounded border-gray-300">@foreach(\$locations as \$loc)<option value="{{\$loc->id}}">{{\$loc->name}}</option>@endforeach</select></div>
            <div class="mb-4"><label>Kondisi</label><select name="condition" required class="w-full rounded border-gray-300"><option value="baik">Baik</option><option value="rusak ringan">Rusak Ringan</option><option value="rusak berat">Rusak Berat</option><option value="hilang">Hilang</option></select></div>
            <div class="mb-4"><label>Jumlah</label><input type="number" name="quantity" required class="w-full rounded border-gray-300"></div>
            <button type="submit" class="bg-indigo-600 text-white py-2 px-6 rounded">Simpan</button>
        </form>
    </div></div></div>
</x-app-layout>
BLADE
);

file_put_contents("$viewsDir/items/edit.blade.php", <<<BLADE
<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Barang</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-8">
        <form action="{{ route('items.update', \$item) }}" method="POST">@csrf @method('PUT')
            <div class="mb-4"><label>Kode Barang</label><input type="text" name="item_code" value="{{\$item->item_code}}" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4"><label>Nama Barang</label><input type="text" name="name" value="{{\$item->name}}" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4"><label>Kategori</label><select name="category_id" required class="w-full rounded border-gray-300">@foreach(\$categories as \$cat)<option value="{{\$cat->id}}" {{\$cat->id == \$item->category_id ? 'selected' : ''}}>{{\$cat->name}}</option>@endforeach</select></div>
            <div class="mb-4"><label>Lokasi</label><select name="location_id" required class="w-full rounded border-gray-300">@foreach(\$locations as \$loc)<option value="{{\$loc->id}}" {{\$loc->id == \$item->location_id ? 'selected' : ''}}>{{\$loc->name}}</option>@endforeach</select></div>
            <div class="mb-4"><label>Kondisi</label><select name="condition" required class="w-full rounded border-gray-300"><option value="baik" {{\$item->condition=='baik'?'selected':''}}>Baik</option><option value="rusak ringan" {{\$item->condition=='rusak ringan'?'selected':''}}>Rusak Ringan</option><option value="rusak berat" {{\$item->condition=='rusak berat'?'selected':''}}>Rusak Berat</option><option value="hilang" {{\$item->condition=='hilang'?'selected':''}}>Hilang</option></select></div>
            <div class="mb-4"><label>Jumlah</label><input type="number" name="quantity" value="{{\$item->quantity}}" required class="w-full rounded border-gray-300"></div>
            <button type="submit" class="bg-amber-500 text-white py-2 px-6 rounded">Perbarui</button>
        </form>
    </div></div></div>
</x-app-layout>
BLADE
);

echo "Views generated!";
?>

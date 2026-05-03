<?php
$viewsDir = __DIR__ . '/resources/views';
function ensureDir($dir) { if (!is_dir($dir)) mkdir($dir, 0755, true); }
ensureDir("$viewsDir/users");

file_put_contents("$viewsDir/users/index.blade.php", <<<BLADE
<x-app-layout>
    <x-slot name="header"><div class="flex justify-between items-center"><h2 class="font-semibold text-xl text-gray-800">Manajemen Pengguna</h2><a href="{{ route('users.create') }}" class="bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg shadow-md">+ Tambah Pengguna</a></div></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))<div class="mb-4 p-4 bg-green-100 text-green-700">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="mb-4 p-4 bg-red-100 text-red-700">{{ session('error') }}</div>@endif
        <div class="bg-white shadow-xl sm:rounded-lg p-6">
            <table class="w-full text-sm text-left"><thead class="text-xs bg-gray-50 border-b"><tr><th class="px-6 py-3">Nama</th><th class="px-6 py-3">Email</th><th class="px-6 py-3">Role</th><th class="px-6 py-3">Aksi</th></tr></thead>
            <tbody>
                @forelse(\$users as \$user)
                <tr class="border-b"><td class="px-6 py-4">{{\$user->name}}</td><td class="px-6 py-4">{{\$user->email}}</td>
                <td class="px-6 py-4">
                    @foreach(\$user->roles as \$role)
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-bold">{{ ucfirst(\$role->name) }}</span>
                    @endforeach
                </td>
                <td class="px-6 py-4 flex space-x-2">
                    <a href="{{ route('users.edit', \$user) }}" class="text-amber-600">Edit</a>
                    @if(\$user->id !== auth()->id())
                    <form action="{{ route('users.destroy', \$user) }}" method="POST">@csrf @method('DELETE')<button type="submit" class="text-red-600" onsubmit="return confirm('Yakin hapus?')">Hapus</button></form>
                    @endif
                </td></tr>
                @empty <tr><td colspan="4" class="px-6 py-4 text-center">Data kosong</td></tr> @endforelse
            </tbody></table>
        </div>
    </div></div>
</x-app-layout>
BLADE
);

file_put_contents("$viewsDir/users/create.blade.php", <<<BLADE
<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Tambah Pengguna</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-8">
        @if (\$errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg"><ul>@foreach (\$errors->all() as \$error)<li>{{\$error}}</li>@endforeach</ul></div>
        @endif
        <form action="{{ route('users.store') }}" method="POST">@csrf
            <div class="mb-4"><label>Nama Lengkap</label><input type="text" name="name" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4"><label>Email</label><input type="email" name="email" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4"><label>Password</label><input type="password" name="password" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4"><label>Konfirmasi Password</label><input type="password" name="password_confirmation" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4"><label>Role / Hak Akses</label><select name="role" required class="w-full rounded border-gray-300">
                @foreach(\$roles as \$role)<option value="{{\$role->name}}">{{ ucfirst(\$role->name) }}</option>@endforeach
            </select></div>
            <button type="submit" class="bg-indigo-600 text-white py-2 px-6 rounded">Simpan</button>
        </form>
    </div></div></div>
</x-app-layout>
BLADE
);

file_put_contents("$viewsDir/users/edit.blade.php", <<<BLADE
<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Pengguna</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-8">
        @if (\$errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg"><ul>@foreach (\$errors->all() as \$error)<li>{{\$error}}</li>@endforeach</ul></div>
        @endif
        <form action="{{ route('users.update', \$user) }}" method="POST">@csrf @method('PUT')
            <div class="mb-4"><label>Nama Lengkap</label><input type="text" name="name" value="{{\$user->name}}" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4"><label>Email</label><input type="email" name="email" value="{{\$user->email}}" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4">
                <label>Password (Kosongkan jika tidak ingin mengubah)</label>
                <input type="password" name="password" class="w-full rounded border-gray-300">
            </div>
            <div class="mb-4">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="w-full rounded border-gray-300">
            </div>
            <div class="mb-4"><label>Role / Hak Akses</label><select name="role" required class="w-full rounded border-gray-300">
                @foreach(\$roles as \$role)
                    <option value="{{\$role->name}}" {{\$user->hasRole(\$role->name) ? 'selected' : ''}}>{{ ucfirst(\$role->name) }}</option>
                @endforeach
            </select></div>
            <button type="submit" class="bg-amber-500 text-white py-2 px-6 rounded">Perbarui Data</button>
        </form>
    </div></div></div>
</x-app-layout>
BLADE
);

echo "Users views generated!";
?>

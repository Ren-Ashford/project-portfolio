<x-app-layout>
    <x-slot name="header"><div class="flex justify-between items-center"><h2 class="font-semibold text-xl text-gray-800">Manajemen Pengguna</h2><a href="{{ route('users.create') }}" class="bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg shadow-md">+ Tambah Pengguna</a></div></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))<div class="mb-4 p-4 bg-green-100 text-green-700">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="mb-4 p-4 bg-red-100 text-red-700">{{ session('error') }}</div>@endif
        <div class="bg-white shadow-xl sm:rounded-lg p-6">
            <table class="w-full text-sm text-left"><thead class="text-xs bg-gray-50 border-b"><tr><th class="px-6 py-3">Nama</th><th class="px-6 py-3">Email</th><th class="px-6 py-3">Role</th><th class="px-6 py-3">Aksi</th></tr></thead>
            <tbody>
                @forelse($users as $user)
                <tr class="border-b"><td class="px-6 py-4">{{$user->name}}</td><td class="px-6 py-4">{{$user->email}}</td>
                <td class="px-6 py-4">
                    @foreach($user->roles as $role)
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-bold">{{ ucfirst($role->name) }}</span>
                    @endforeach
                </td>
                <td class="px-6 py-4 flex space-x-2">
                    <a href="{{ route('users.edit', $user) }}" class="text-amber-600">Edit</a>
                    @if($user->id !== auth()->id())
                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="delete-form">@csrf @method('DELETE')<button type="submit" class="text-red-600">Hapus</button></form>
                    @endif
                </td></tr>
                @empty <tr><td colspan="4" class="px-6 py-4 text-center">Data kosong</td></tr> @endforelse
            </tbody></table>
        </div>
    </div></div>
</x-app-layout>
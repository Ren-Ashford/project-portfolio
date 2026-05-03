<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Pengguna</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-8">
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg"><ul>@foreach ($errors->all() as $error)<li>{{$error}}</li>@endforeach</ul></div>
        @endif
        <form action="{{ route('users.update', $user) }}" method="POST">@csrf @method('PUT')
            <div class="mb-4"><label>Nama Lengkap</label><input type="text" name="name" value="{{$user->name}}" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4"><label>Email</label><input type="email" name="email" value="{{$user->email}}" required class="w-full rounded border-gray-300"></div>
            <div class="mb-4">
                <label>Password (Kosongkan jika tidak ingin mengubah)</label>
                <input type="password" name="password" class="w-full rounded border-gray-300">
            </div>
            <div class="mb-4">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="w-full rounded border-gray-300">
            </div>
            <div class="mb-4"><label>Role / Hak Akses</label><select name="role" required class="w-full rounded border-gray-300">
                @foreach($roles as $role)
                    <option value="{{$role->name}}" {{$user->hasRole($role->name) ? 'selected' : ''}}>{{ ucfirst($role->name) }}</option>
                @endforeach
            </select></div>
            <button type="submit" class="bg-amber-500 text-white py-2 px-6 rounded">Perbarui Data</button>
        </form>
    </div></div></div>
</x-app-layout>
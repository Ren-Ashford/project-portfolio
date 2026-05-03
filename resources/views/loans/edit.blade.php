<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Update Peminjaman</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-8">
        <form action="{{ route('loans.update', $loan) }}" method="POST">@csrf @method('PUT')
            <div class="mb-4"><label>Status Pengembalian</label>
                <select name="status" class="w-full rounded border-gray-300" required>
                    <option value="borrowed" {{$loan->status == 'borrowed' ? 'selected' : ''}}>Sedang Dipinjam</option>
                    <option value="returned" {{$loan->status == 'returned' ? 'selected' : ''}}>Dikembalikan</option>
                    <option value="overdue" {{$loan->status == 'overdue' ? 'selected' : ''}}>Terlambat</option>
                </select>
            </div>
            <button type="submit" class="bg-amber-500 text-white py-2 px-6 rounded">Update Status</button>
        </form>
    </div></div></div>
</x-app-layout>
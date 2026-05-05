<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Update Peminjaman</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-8">
        <form action="{{ route('loans.update', $loan) }}" method="POST">@csrf @method('PUT')
            <div class="mb-4"><label>Status Pengembalian</label>
                <select name="status" id="status-select" class="w-full rounded border-gray-300" required onchange="toggleCondition()">
                    <option value="borrowed" {{$loan->status == 'borrowed' ? 'selected' : ''}}>Sedang Dipinjam</option>
                    <option value="returned" {{$loan->status == 'returned' ? 'selected' : ''}}>Dikembalikan</option>
                    <option value="overdue" {{$loan->status == 'overdue' ? 'selected' : ''}}>Terlambat</option>
                </select>
            </div>
            
            <div id="condition-container" class="mb-6 p-4 bg-gray-50 border border-gray-200 rounded-lg" style="display: {{$loan->status == 'returned' ? 'block' : 'none'}};">
                <label class="block font-medium text-gray-700 mb-1">Kondisi Setelah Dikembalikan</label>
                <p class="text-xs text-gray-500 mb-3">Pilih kondisi barang saat ini untuk menyesuaikan stok dengan benar.</p>
                <select name="return_condition" class="w-full rounded border-gray-300">
                    <option value="qty_good">Baik</option>
                    <option value="qty_minor_damage">Rusak Ringan</option>
                    <option value="qty_severe_damage">Rusak Berat</option>
                    <option value="qty_lost">Hilang</option>
                </select>
            </div>

            <script>
                function toggleCondition() {
                    const status = document.getElementById('status-select').value;
                    const container = document.getElementById('condition-container');
                    if(status === 'returned') {
                        container.style.display = 'block';
                    } else {
                        container.style.display = 'none';
                    }
                }
            </script>
            <button type="submit" class="bg-amber-500 text-white py-2 px-6 rounded">Update Status</button>
        </form>
    </div></div></div>
</x-app-layout>
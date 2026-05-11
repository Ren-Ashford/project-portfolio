<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanRequest;
use App\Models\Loan;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $query = Loan::with(['item', 'user']);

        // Batasi data untuk guru (hanya lihat datanya sendiri)
        if (!Auth::user()->hasAnyRole(['admin', 'pimpinan'])) {
            $query->where('user_id', Auth::id());
        }

        // Fitur Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('item', function ($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%")
                       ->orWhere('item_code', 'like', "%{$search}%");
                })->orWhereHas('user', function ($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%");
                });
            });
        }

        // Fitur Filter Kategori
        if ($request->filled('category')) {
            $category = $request->category;
            $query->whereHas('item', function ($q) use ($category) {
                $q->where('category_id', $category);
            });
        }

        $loans = $query->latest()->get();
        $categories = \App\Models\Category::all();

        return view('loans.index', compact('loans', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $items = Item::with(['category', 'location'])->where('qty_good', '>', 0)->get();
        $categories = \App\Models\Category::all();
        return view('loans.create', compact('items', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLoanRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $item = Item::lockForUpdate()->find($request->item_id);

            // Check if there's enough quantity
            if ((int) $item->qty_good < (int) $request->quantity) {
                return redirect()->back()->with('error', 'Jumlah barang baik tidak cukup untuk dipinjam.');
            }

            // Create loan
            $loan = Loan::create([
                'item_id' => $request->item_id,
                'user_id' => Auth::id(),
                'quantity' => $request->quantity,
                'borrow_date' => now(),
                'return_date' => $request->return_date,
                'status' => 'borrowed',
                'notes' => $request->notes,
            ]);

            // Reduce item quantity
            $item->update([
                'qty_good' => $item->qty_good - $request->quantity,
                'quantity' => $item->quantity - $request->quantity,
            ]);

            // Auto-record transaction out
            \App\Models\Transaction::create([
                'item_id' => $request->item_id,
                'user_id' => Auth::id(),
                'type' => 'out',
                'quantity' => $request->quantity,
                'transaction_date' => now(),
                'description' => 'Dipinjam oleh ' . Auth::user()->name,
            ]);

            return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dibuat!');
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Loan $loan)
    {
        $loan->load(['item', 'user']);
        return view('loans.show', compact('loan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Loan $loan)
    {
        $this->authorize('update', $loan);
        $items = Item::all();
        return view('loans.edit', compact('loan', 'items'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLoanRequest $request, Loan $loan)
    {
        $this->authorize('update', $loan);

        return DB::transaction(function () use ($request, $loan) {
            $item = Item::lockForUpdate()->find($loan->item_id);
            $loanRecord = Loan::lockForUpdate()->find($loan->id);

            $oldStatus = $loanRecord->status;
            $newStatus = $request->status;

            // If transitioning from borrowed/overdue to returned
            if ($newStatus === 'returned' && in_array($oldStatus, ['borrowed', 'overdue'])) {
                $returnCond = $request->return_condition ?? 'qty_good';
                $item->update([
                    $returnCond => $item->$returnCond + $loanRecord->quantity,
                    'quantity' => $item->quantity + $loanRecord->quantity,
                ]);

                $loanRecord->update(['returned_at' => now()]);

                // Auto-record transaction in
                \App\Models\Transaction::create([
                    'item_id' => $loanRecord->item_id,
                    'user_id' => Auth::id(),
                    'type' => 'in',
                    'quantity' => $loanRecord->quantity,
                    'transaction_date' => now(),
                    'description' => 'Dikembalikan oleh ' . ($loanRecord->user->name ?? 'Peminjam'),
                ]);
            }

            // If transitioning from returned to borrowed/overdue (un-returning)
            if (in_array($newStatus, ['borrowed', 'overdue']) && $oldStatus === 'returned') {
                if ((int) $item->qty_good < (int) $loanRecord->quantity) {
                    return redirect()->back()->with('error', 'Jumlah barang baik tidak cukup untuk mengaktifkan kembali pinjaman.');
                }

                $item->update([
                    'qty_good' => $item->qty_good - $loanRecord->quantity,
                    'quantity' => $item->quantity - $loanRecord->quantity,
                ]);

                $loanRecord->update(['returned_at' => null]);

                \App\Models\Transaction::create([
                    'item_id' => $loanRecord->item_id,
                    'user_id' => Auth::id(),
                    'type' => 'out',
                    'quantity' => $loanRecord->quantity,
                    'transaction_date' => now(),
                    'description' => 'Pinjaman diaktifkan kembali oleh ' . Auth::user()->name,
                ]);
            }

            $loanRecord->update($request->validated());

            return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil diperbarui!');
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Loan $loan)
    {
        $this->authorize('delete', $loan);

        return DB::transaction(function () use ($loan) {
            $item = Item::lockForUpdate()->find($loan->item_id);
            $loanRecord = Loan::lockForUpdate()->find($loan->id);

            // If loan is still borrowed or overdue, return the quantity
            if (in_array($loanRecord->status, ['borrowed', 'overdue'])) {
                $item->update([
                    'qty_good' => $item->qty_good + $loanRecord->quantity,
                    'quantity' => $item->quantity + $loanRecord->quantity,
                ]);
            }

            $loanRecord->delete();

            return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dihapus!');
        });
    }
    public function exportCsv()
    {
        $loans = Loan::with(['item', 'user'])->latest()->get();

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=riwayat_peminjaman_" . date('Y-m-d') . ".csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['ID', 'Barang', 'Peminjam', 'Jumlah', 'Tanggal Pinjam', 'Batas Waktu', 'Waktu Kembali', 'Status', 'Catatan'];

        $callback = function() use($loans, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($loans as $loan) {
                fputcsv($file, [
                    $loan->id,
                    $loan->item->name ?? 'Barang Dihapus',
                    $loan->user->name ?? 'User Dihapus',
                    $loan->quantity,
                    $loan->borrow_date,
                    $loan->return_date,
                    $loan->returned_at ?? '-',
                    $loan->status,
                    $loan->notes ?? '-'
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

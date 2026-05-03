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
    public function index()
    {
        $loans = Loan::with(['item', 'user'])
            ->latest()
            ->get();
        return view('loans.index', compact('loans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $items = Item::with('category')->where('quantity', '>', 0)->get();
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
            if ((int) $item->quantity < (int) $request->quantity) {
                return redirect()->back()->with('error', 'Jumlah barang tidak cukup untuk dipinjam.');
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
                $item->update([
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
                if ((int) $item->quantity < (int) $loanRecord->quantity) {
                    return redirect()->back()->with('error', 'Jumlah barang tidak cukup untuk mengaktifkan kembali pinjaman.');
                }

                $item->update([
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
                    'quantity' => $item->quantity + $loanRecord->quantity,
                ]);
            }

            $loanRecord->delete();

            return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dihapus!');
        });
    }
}

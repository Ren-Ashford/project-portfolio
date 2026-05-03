<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanRequest;
use App\Models\Loan;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;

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
        $items = Item::where('quantity', '>', 0)->get();
        return view('loans.create', compact('items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLoanRequest $request)
    {
        $item = Item::find($request->item_id);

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

        $oldStatus = $loan->status;
        $newStatus = $request->status;

        // If transitioning from borrowed/overdue to returned
        if ($newStatus === 'returned' && in_array($oldStatus, ['borrowed', 'overdue'])) {
            $loan->item->update([
                'quantity' => $loan->item->quantity + $loan->quantity,
            ]);

            $loan->update(['returned_at' => now()]);

            // Auto-record transaction in
            \App\Models\Transaction::create([
                'item_id' => $loan->item_id,
                'user_id' => Auth::id(),
                'type' => 'in',
                'quantity' => $loan->quantity,
                'transaction_date' => now(),
                'description' => 'Dikembalikan oleh ' . ($loan->user->name ?? 'Peminjam'),
            ]);
        }

        // If transitioning from returned to borrowed/overdue (un-returning)
        if (in_array($newStatus, ['borrowed', 'overdue']) && $oldStatus === 'returned') {
            $loan->item->update([
                'quantity' => $loan->item->quantity - $loan->quantity,
            ]);

            $loan->update(['returned_at' => null]);

            \App\Models\Transaction::create([
                'item_id' => $loan->item_id,
                'user_id' => Auth::id(),
                'type' => 'out',
                'quantity' => $loan->quantity,
                'transaction_date' => now(),
                'description' => 'Pinjaman diaktifkan kembali oleh ' . Auth::user()->name,
            ]);
        }

        $loan->update($request->validated());

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Loan $loan)
    {
        $this->authorize('delete', $loan);

        // If loan is still borrowed or overdue, return the quantity
        if (in_array($loan->status, ['borrowed', 'overdue'])) {
            $loan->item->update([
                'quantity' => $loan->item->quantity + $loan->quantity,
            ]);
        }

        $loan->delete();

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dihapus!');
    }
}

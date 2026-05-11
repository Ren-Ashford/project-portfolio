<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Models\Transaction;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $query = Transaction::with(['item', 'user']);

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

        $transactions = $query->latest()->get();
        $categories = \App\Models\Category::all();

        return view('transactions.index', compact('transactions', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $items = Item::all();
        return view('transactions.create', compact('items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTransactionRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $item = Item::lockForUpdate()->find($request->item_id);

            // Validate quantity for outgoing transaction
            if ($request->type === 'out' && (int) $item->quantity < (int) $request->quantity) {
                return redirect()->back()->with('error', 'Jumlah barang tidak cukup.');
            }

            // Create transaction
            Transaction::create([
                'item_id' => $request->item_id,
                'user_id' => Auth::id(),
                'type' => $request->type,
                'quantity' => $request->quantity,
                'transaction_date' => $request->transaction_date,
                'description' => $request->description,
            ]);

            // Update item quantity
            if ($request->type === 'in') {
                $item->update([
                    'qty_good' => $item->qty_good + $request->quantity,
                    'quantity' => $item->quantity + $request->quantity,
                ]);
            } else {
                $item->update([
                    'qty_good' => $item->qty_good - $request->quantity,
                    'quantity' => $item->quantity - $request->quantity,
                ]);
            }

            return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dicatat!');
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['item', 'user']);
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        $items = Item::all();
        return view('transactions.edit', compact('transaction', 'items'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        $this->authorize('update', $transaction);

        // Only admin can update transactions
        if (!Auth::user()->hasRole('admin')) {
            return redirect()->route('transactions.index')->with('error', 'Anda tidak memiliki izin untuk mengubah transaksi.');
        }

        // For now, prevent updates as transactions should be immutable
        return redirect()->route('transactions.index')->with('error', 'Transaksi tidak dapat diubah. Hapus dan buat yang baru.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        // Only admin can delete transactions
        if (!Auth::user()->hasRole('admin')) {
            return redirect()->route('transactions.index')->with('error', 'Anda tidak punya akses untuk menghapus transaksi.');
        }

        return DB::transaction(function () use ($transaction) {
            $item = Item::lockForUpdate()->find($transaction->item_id);
            $type = $transaction->type;
            $quantity = $transaction->quantity;

            // Reverse the transaction effect on item quantity
            if ($type === 'in') {
                $item->update([
                    'qty_good' => $item->qty_good - $quantity,
                    'quantity' => $item->quantity - $quantity,
                ]);
            } else {
                $item->update([
                    'qty_good' => $item->qty_good + $quantity,
                    'quantity' => $item->quantity + $quantity,
                ]);
            }

            $transaction->delete();

            return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus!');
        });
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Item;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Support\Facades\DB;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::with(['category', 'location'])->paginate(10);
        return view('items.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $locations = Location::all();
        return view('items.create', compact('categories', 'locations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreItemRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $item = Item::create($request->validated());

            if ($item->quantity > 0) {
                \App\Models\Transaction::create([
                    'item_id' => $item->id,
                    'user_id' => auth()->id(),
                    'type' => 'in',
                    'quantity' => $item->quantity,
                    'transaction_date' => now(),
                    'description' => 'Stok awal (Barang baru)',
                ]);
            }

            return redirect()->route('items.index')->with('success', 'Barang berhasil ditambahkan!');
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        $item->load(['category', 'location', 'transactions', 'loans']);
        return view('items.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        $categories = Category::all();
        $locations = Location::all();
        return view('items.edit', compact('item', 'categories', 'locations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateItemRequest $request, Item $item)
    {
        return DB::transaction(function () use ($request, $item) {
            $itemRecord = Item::lockForUpdate()->find($item->id);
            $oldQuantity = $itemRecord->quantity;
            $itemRecord->update($request->validated());
            $newQuantity = $itemRecord->quantity;

            if ($oldQuantity !== $newQuantity) {
                $difference = $newQuantity - $oldQuantity;
                \App\Models\Transaction::create([
                    'item_id' => $itemRecord->id,
                    'user_id' => auth()->id(),
                    'type' => $difference > 0 ? 'in' : 'out',
                    'quantity' => abs($difference),
                    'transaction_date' => now(),
                    'description' => 'Penyesuaian stok manual oleh Admin',
                ]);
            }

            return redirect()->route('items.index')->with('success', 'Barang berhasil diperbarui!');
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('items.index')->with('success', 'Barang berhasil dihapus!');
    }
}

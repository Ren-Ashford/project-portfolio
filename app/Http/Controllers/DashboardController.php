<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;
use App\Models\Location;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalItems = Item::sum('quantity');
        $totalCategories = Category::count();
        $totalLocations = Location::count();
        $activeLoans = Loan::where('status', 'borrowed')->count();

        $items = Item::with(['category', 'location'])->latest()->take(5)->get();
        
        $lowStockItems = collect();
        $topBorrowedItems = collect();

        if (auth()->user()->hasAnyRole(['admin', 'pimpinan'])) {
            $lowStockItems = Item::where('qty_good', '<=', 5)->get();
            $topBorrowedItems = Item::withCount('loans')->orderBy('loans_count', 'desc')->take(5)->get();
        }

        return view('dashboard', compact('totalItems', 'totalCategories', 'totalLocations', 'activeLoans', 'items', 'lowStockItems', 'topBorrowedItems'));
    }
}

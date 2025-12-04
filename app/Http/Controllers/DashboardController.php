<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProducts = Product::count();
        $totalStock = Product::sum('stock');
        $totalStockIn = StockIn::sum('quantity');
        $totalStockOut = StockOut::sum('quantity');

        $recentStockIn = StockIn::with(['product', 'user'])->latest()->take(5)->get();
        $recentStockOut = StockOut::with(['product', 'user'])->latest()->take(5)->get();

        return view('dashboard.index', compact([
            'totalProducts',
            'totalStock',
            'totalStockIn',
            'totalStockOut',
            'recentStockIn',
            'recentStockOut'
        ]));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockInController extends Controller
{
    public function index(): View
    {
        $stockIns = StockIn::with(['product', 'user'])->paginate(15);
        return view('stock-in.index', compact('stockIns'));
    }

    public function create(): View
    {
        $products = Product::all();
        return view('stock-in.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reference' => 'required|unique:stock_ins',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:1',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();

        $stockIn = StockIn::create($validated);

        // Update product stock
        $product = Product::find($validated['product_id']);
        $product->increment('stock', $validated['quantity']);

        return redirect()->route('stock-in.index')->with('success', 'Stok masuk berhasil dicatat');
    }

    public function show(StockIn $stockIn): View
    {
        $stockIn->load(['product', 'user']);
        return view('stock-in.show', compact('stockIn'));
    }

    public function destroy(StockIn $stockIn)
    {
        // Revert product stock
        $stockIn->product->decrement('stock', $stockIn->quantity);
        $stockIn->delete();

        return redirect()->route('stock-in.index')->with('success', 'Stok masuk berhasil dihapus');
    }
}

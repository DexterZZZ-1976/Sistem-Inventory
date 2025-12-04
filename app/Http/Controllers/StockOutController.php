<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockOut;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockOutController extends Controller
{
    public function index(): View
    {
        $stockOuts = StockOut::with(['product', 'user'])->paginate(15);
        return view('stock-out.index', compact('stockOuts'));
    }

    public function create(): View
    {
        $products = Product::where('stock', '>', 0)->get();
        return view('stock-out.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reference' => 'required|unique:stock_outs',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:1',
            'reason' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        // Check stock availability
        $product = Product::find($validated['product_id']);
        if ($product->stock < $validated['quantity']) {
            return back()->with('error', 'Stok tidak cukup')->withInput();
        }

        $validated['user_id'] = auth()->id();

        $stockOut = StockOut::create($validated);

        // Update product stock
        $product->decrement('stock', $validated['quantity']);

        return redirect()->route('stock-out.index')->with('success', 'Stok keluar berhasil dicatat');
    }

    public function show(StockOut $stockOut): View
    {
        $stockOut->load(['product', 'user']);
        return view('stock-out.show', compact('stockOut'));
    }

    public function destroy(StockOut $stockOut)
    {
        // Revert product stock
        $stockOut->product->increment('stock', $stockOut->quantity);
        $stockOut->delete();

        return redirect()->route('stock-out.index')->with('success', 'Stok keluar berhasil dihapus');
    }
}

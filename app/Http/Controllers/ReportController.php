<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('reports.index');
    }

    public function stockReport(Request $request): View
    {
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : now();

        $products = Product::with(['stockIns' => function ($query) use ($startDate, $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }, 'stockOuts' => function ($query) use ($startDate, $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }])->get();

        return view('reports.stock', compact('products', 'startDate', 'endDate'));
    }

    public function transactionReport(Request $request): View
    {
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : now();

        $stockIns = StockIn::with(['product', 'user'])->whereBetween('created_at', [$startDate, $endDate])->get();
        $stockOuts = StockOut::with(['product', 'user'])->whereBetween('created_at', [$startDate, $endDate])->get();

        return view('reports.transactions', compact('stockIns', 'stockOuts', 'startDate', 'endDate'));
    }

    public function categoryReport(Request $request): View
    {
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : now();

        $categories = \App\Models\Category::with(['products' => function ($query) use ($startDate, $endDate) {
            $query->with(['stockIns' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            }, 'stockOuts' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            }]);
        }])->get();

        return view('reports.category', compact('categories', 'startDate', 'endDate'));
    }

    public function downloadStockReport(Request $request)
    {
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : now();
        $format = $request->input('format', 'csv');

        $products = Product::with(['stockIns' => function ($query) use ($startDate, $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }, 'stockOuts' => function ($query) use ($startDate, $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }])->get();

        if ($format === 'csv') {
            return $this->exportStockCsv($products, $startDate, $endDate);
        } else {
            return view('reports.stock-pdf', compact('products', 'startDate', 'endDate'));
        }
    }

    public function downloadTransactionReport(Request $request)
    {
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : now();
        $format = $request->input('format', 'csv');

        $stockIns = StockIn::with(['product', 'user'])->whereBetween('created_at', [$startDate, $endDate])->get();
        $stockOuts = StockOut::with(['product', 'user'])->whereBetween('created_at', [$startDate, $endDate])->get();

        if ($format === 'csv') {
            return $this->exportTransactionCsv($stockIns, $stockOuts, $startDate, $endDate);
        } else {
            return view('reports.transaction-pdf', compact('stockIns', 'stockOuts', 'startDate', 'endDate'));
        }
    }

    public function downloadCategoryReport(Request $request)
    {
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : now();
        $format = $request->input('format', 'csv');

        $categories = \App\Models\Category::with(['products' => function ($query) use ($startDate, $endDate) {
            $query->with(['stockIns' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            }, 'stockOuts' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            }]);
        }])->get();

        if ($format === 'csv') {
            return $this->exportCategoryCsv($categories, $startDate, $endDate);
        } else {
            return view('reports.category-pdf', compact('categories', 'startDate', 'endDate'));
        }
    }

    private function exportStockCsv($products, $startDate, $endDate)
    {
        $filename = 'laporan-stok-' . now()->format('Y-m-d-His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $handle = fopen('php://memory', 'r+');

        // Header
        fputcsv($handle, ['LAPORAN STOK PRODUK']);
        fputcsv($handle, ['Periode: ' . $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y')]);
        fputcsv($handle, []);
        fputcsv($handle, ['Kode', 'Nama Produk', 'Kategori', 'Harga', 'Stok Awal', 'Masuk', 'Keluar', 'Stok Akhir']);

        foreach ($products as $product) {
            $initialStock = $product->stock + $product->stockOuts->sum('quantity') - $product->stockIns->sum('quantity');
            fputcsv($handle, [
                $product->code,
                $product->name,
                $product->category->name,
                $product->price,
                $initialStock,
                $product->stockIns->sum('quantity'),
                $product->stockOuts->sum('quantity'),
                $product->stock,
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv, 200, $headers);
    }

    private function exportTransactionCsv($stockIns, $stockOuts, $startDate, $endDate)
    {
        $filename = 'laporan-transaksi-' . now()->format('Y-m-d-His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $handle = fopen('php://memory', 'r+');

        // Header
        fputcsv($handle, ['LAPORAN TRANSAKSI STOK']);
        fputcsv($handle, ['Periode: ' . $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y')]);
        fputcsv($handle, []);

        // Stok Masuk
        fputcsv($handle, ['STOK MASUK']);
        fputcsv($handle, ['Referensi', 'Produk', 'Jumlah', 'User', 'Tanggal']);
        foreach ($stockIns as $item) {
            fputcsv($handle, [
                $item->reference,
                $item->product->name,
                $item->quantity,
                $item->user->name,
                $item->created_at->format('d/m/Y H:i'),
            ]);
        }

        fputcsv($handle, []);
        fputcsv($handle, ['Total Masuk', $stockIns->sum('quantity')]);
        fputcsv($handle, []);

        // Stok Keluar
        fputcsv($handle, ['STOK KELUAR']);
        fputcsv($handle, ['Referensi', 'Produk', 'Jumlah', 'Alasan', 'User', 'Tanggal']);
        foreach ($stockOuts as $item) {
            fputcsv($handle, [
                $item->reference,
                $item->product->name,
                $item->quantity,
                $item->reason,
                $item->user->name,
                $item->created_at->format('d/m/Y H:i'),
            ]);
        }

        fputcsv($handle, []);
        fputcsv($handle, ['Total Keluar', $stockOuts->sum('quantity')]);

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv, 200, $headers);
    }

    private function exportCategoryCsv($categories, $startDate, $endDate)
    {
        $filename = 'laporan-kategori-' . now()->format('Y-m-d-His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $handle = fopen('php://memory', 'r+');

        // Header
        fputcsv($handle, ['LAPORAN STOK PER KATEGORI']);
        fputcsv($handle, ['Periode: ' . $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y')]);
        fputcsv($handle, []);

        foreach ($categories as $category) {
            fputcsv($handle, ['KATEGORI: ' . $category->name]);
            fputcsv($handle, ['Kode', 'Nama Produk', 'Harga', 'Masuk', 'Keluar', 'Stok']);

            foreach ($category->products as $product) {
                fputcsv($handle, [
                    $product->code,
                    $product->name,
                    $product->price,
                    $product->stockIns->sum('quantity'),
                    $product->stockOuts->sum('quantity'),
                    $product->stock,
                ]);
            }

            fputcsv($handle, []);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv, 200, $headers);
    }
}

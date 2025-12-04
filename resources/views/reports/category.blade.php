@extends('layouts.app')

@section('title', 'Laporan Per Kategori')

@section('content')
<div class="card mb-3">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h6 class="m-0">Filter Laporan</h6>
        <div class="btn-group" role="group">
            <a href="{{ route('reports.category.download', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d'), 'format' => 'csv']) }}" 
               class="btn btn-sm btn-success" title="Download CSV">
                <i class="bi bi-file-earmark-spreadsheet"></i> CSV
            </a>
            <a href="{{ route('reports.category.download', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d'), 'format' => 'pdf']) }}" 
               class="btn btn-sm btn-danger" title="Download PDF">
                <i class="bi bi-file-earmark-pdf"></i> PDF
            </a>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('reports.category') }}" class="row g-3">
            <div class="col-md-5">
                <label for="start_date" class="form-label">Tanggal Mulai</label>
                <input type="date" class="form-control" id="start_date" name="start_date" 
                       value="{{ $startDate->format('Y-m-d') }}">
            </div>
            <div class="col-md-5">
                <label for="end_date" class="form-label">Tanggal Akhir</label>
                <input type="date" class="form-control" id="end_date" name="end_date" 
                       value="{{ $endDate->format('Y-m-d') }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

@foreach($categories as $category)
<div class="card mb-3">
    <div class="card-header bg-light">
        <h6 class="m-0">{{ $category->name }}</h6>
    </div>
    <div class="card-body">
        @if($category->products->count() > 0)
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($category->products as $product)
                    <tr>
                        <td>{{ $product->code }}</td>
                        <td>{{ $product->name }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td><span class="badge bg-success">{{ $product->stockIns->sum('quantity') }}</span></td>
                        <td><span class="badge bg-danger">{{ $product->stockOuts->sum('quantity') }}</span></td>
                        <td><strong>{{ $product->stock }}</strong></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-muted text-center">Tidak ada produk di kategori ini</p>
        @endif
    </div>
</div>
@endforeach
@endsection

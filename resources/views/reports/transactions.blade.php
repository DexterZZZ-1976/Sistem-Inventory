@extends('layouts.app')

@section('title', 'Laporan Transaksi')

@section('content')
<div class="card mb-3">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h6 class="m-0">Filter Laporan</h6>
        <div class="btn-group" role="group">
            <a href="{{ route('reports.transactions.download', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d'), 'format' => 'csv']) }}" 
               class="btn btn-sm btn-success" title="Download CSV">
                <i class="bi bi-file-earmark-spreadsheet"></i> CSV
            </a>
            <a href="{{ route('reports.transactions.download', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d'), 'format' => 'pdf']) }}" 
               class="btn btn-sm btn-danger" title="Download PDF">
                <i class="bi bi-file-earmark-pdf"></i> PDF
            </a>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('reports.transactions') }}" class="row g-3">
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

<div class="row mb-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body text-center">
                <h6 class="text-muted">Total Masuk</h6>
                <h3 class="m-0">{{ $stockIns->sum('quantity') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body text-center">
                <h6 class="text-muted">Total Keluar</h6>
                <h3 class="m-0">{{ $stockOuts->sum('quantity') }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="m-0">Laporan Stok Masuk</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Ref</th>
                                <th>Produk</th>
                                <th>Qty</th>
                                <th>User</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stockIns as $item)
                            <tr>
                                <td><small>{{ $item->reference }}</small></td>
                                <td><small>{{ $item->product->name }}</small></td>
                                <td><small><span class="badge bg-success">{{ $item->quantity }}</span></small></td>
                                <td><small>{{ $item->user->name }}</small></td>
                                <td><small>{{ $item->created_at->format('d/m/Y') }}</small></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted small">Tidak ada data</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="m-0">Laporan Stok Keluar</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Ref</th>
                                <th>Produk</th>
                                <th>Qty</th>
                                <th>Alasan</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stockOuts as $item)
                            <tr>
                                <td><small>{{ $item->reference }}</small></td>
                                <td><small>{{ $item->product->name }}</small></td>
                                <td><small><span class="badge bg-danger">{{ $item->quantity }}</span></small></td>
                                <td><small>{{ $item->reason }}</small></td>
                                <td><small>{{ $item->created_at->format('d/m/Y') }}</small></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted small">Tidak ada data</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

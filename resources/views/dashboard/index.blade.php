@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card bg-primary-light">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Produk</h6>
                        <h3 class="m-0">{{ $totalProducts }}</h3>
                    </div>
                    <div style="font-size: 2.5rem; color: #3498db;">
                        <i class="bi bi-box"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #27ae60; background-color: #eafaf1;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Stok</h6>
                        <h3 class="m-0">{{ $totalStock }}</h3>
                    </div>
                    <div style="font-size: 2.5rem; color: #27ae60;">
                        <i class="bi bi-stack"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #f39c12; background-color: #fef9e7;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Stok Masuk (Hari Ini)</h6>
                        <h3 class="m-0">{{ $recentStockIn->sum('quantity') }}</h3>
                    </div>
                    <div style="font-size: 2.5rem; color: #f39c12;">
                        <i class="bi bi-arrow-down-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #e74c3c; background-color: #fadbd8;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Stok Keluar (Hari Ini)</h6>
                        <h3 class="m-0">{{ $recentStockOut->sum('quantity') }}</h3>
                    </div>
                    <div style="font-size: 2.5rem; color: #e74c3c;">
                        <i class="bi bi-arrow-up-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="m-0">Stok Masuk Terbaru</h6>
            </div>
            <div class="card-body">
                @if($recentStockIn->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Referensi</th>
                                    <th>Produk</th>
                                    <th>Qty</th>
                                    <th>User</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentStockIn as $item)
                                <tr>
                                    <td><small>{{ $item->reference }}</small></td>
                                    <td><small>{{ $item->product->name }}</small></td>
                                    <td><small><span class="badge bg-success">{{ $item->quantity }}</span></small></td>
                                    <td><small>{{ $item->user->name }}</small></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center">Belum ada data stok masuk</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="m-0">Stok Keluar Terbaru</h6>
            </div>
            <div class="card-body">
                @if($recentStockOut->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Referensi</th>
                                    <th>Produk</th>
                                    <th>Qty</th>
                                    <th>User</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentStockOut as $item)
                                <tr>
                                    <td><small>{{ $item->reference }}</small></td>
                                    <td><small>{{ $item->product->name }}</small></td>
                                    <td><small><span class="badge bg-danger">{{ $item->quantity }}</span></small></td>
                                    <td><small>{{ $item->user->name }}</small></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center">Belum ada data stok keluar</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

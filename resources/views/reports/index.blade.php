@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-body text-center">
                <i class="bi bi-stack" style="font-size: 2.5rem; color: #3498db;"></i>
                <h6 class="mt-3">Laporan Stok</h6>
                <p class="text-muted small">Lihat laporan stok produk per kategori</p>
                <a href="{{ route('reports.stock') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-arrow-right"></i> Buka
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-body text-center">
                <i class="bi bi-arrow-left-right" style="font-size: 2.5rem; color: #27ae60;"></i>
                <h6 class="mt-3">Laporan Transaksi</h6>
                <p class="text-muted small">Lihat laporan stok masuk dan keluar</p>
                <a href="{{ route('reports.transactions') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-arrow-right"></i> Buka
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-body text-center">
                <i class="bi bi-pie-chart" style="font-size: 2.5rem; color: #f39c12;"></i>
                <h6 class="mt-3">Laporan Per Kategori</h6>
                <p class="text-muted small">Analisis stok berdasarkan kategori produk</p>
                <a href="{{ route('reports.category') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-arrow-right"></i> Buka
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

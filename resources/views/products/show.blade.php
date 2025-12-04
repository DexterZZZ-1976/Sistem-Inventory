@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="m-0">Informasi Produk</h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted">Kode Produk</p>
                        <h6>{{ $product->code }}</h6>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted">Nama Produk</p>
                        <h6>{{ $product->name }}</h6>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted">Kategori</p>
                        <h6>{{ $product->category->name }}</h6>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted">Unit</p>
                        <h6>{{ $product->unit }}</h6>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted">Harga</p>
                        <h6>Rp {{ number_format($product->price, 0, ',', '.') }}</h6>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted">Stok Saat Ini</p>
                        <h6><span class="badge bg-success">{{ $product->stock }}</span></h6>
                    </div>
                </div>

                @if($product->description)
                <div class="mb-3">
                    <p class="text-muted">Deskripsi</p>
                    <p>{{ $product->description }}</p>
                </div>
                @endif

                <div class="d-flex gap-2">
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-x"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header bg-light">
                <h6 class="m-0">Statistik Stok</h6>
            </div>
            <div class="card-body">
                <p class="text-muted mb-2">Total Masuk</p>
                <h5 class="mb-3">{{ $product->stockIns->sum('quantity') }}</h5>

                <p class="text-muted mb-2">Total Keluar</p>
                <h5>{{ $product->stockOuts->sum('quantity') }}</h5>
            </div>
        </div>
    </div>
</div>
@endsection

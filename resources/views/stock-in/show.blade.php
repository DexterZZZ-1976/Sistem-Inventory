@extends('layouts.app')

@section('title', 'Detail Stok Masuk')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="m-0">Informasi Stok Masuk</h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted">Referensi</p>
                        <h6>{{ $stockIn->reference }}</h6>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted">Produk</p>
                        <h6>{{ $stockIn->product->name }}</h6>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted">Jumlah</p>
                        <h6><span class="badge bg-success">{{ $stockIn->quantity }}</span></h6>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted">User</p>
                        <h6>{{ $stockIn->user->name }}</h6>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <p class="text-muted">Tanggal</p>
                        <h6>{{ $stockIn->created_at->format('d/m/Y H:i:s') }}</h6>
                    </div>
                </div>

                @if($stockIn->notes)
                <div class="mb-3">
                    <p class="text-muted">Catatan</p>
                    <p>{{ $stockIn->notes }}</p>
                </div>
                @endif

                <div class="d-flex gap-2">
                    <a href="{{ route('stock-in.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-x"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

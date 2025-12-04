@extends('layouts.app')

@section('title', 'Tambah Stok Keluar')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="m-0">Form Tambah Stok Keluar</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('stock-out.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="reference" class="form-label">Referensi *</label>
                        <input type="text" class="form-control @error('reference') is-invalid @enderror" 
                               id="reference" name="reference" value="{{ old('reference', 'STK-OUT-' . strtoupper(uniqid())) }}" required>
                        @error('reference') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="product_id" class="form-label">Produk *</label>
                        <select class="form-select @error('product_id') is-invalid @enderror" 
                                id="product_id" name="product_id" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->code }} - {{ $product->name }} (Stok: {{ $product->stock }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label">Jumlah *</label>
                        <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                               id="quantity" name="quantity" value="{{ old('quantity') }}" min="1" required>
                        @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="reason" class="form-label">Alasan *</label>
                        <select class="form-select @error('reason') is-invalid @enderror" 
                                id="reason" name="reason" required>
                            <option value="">-- Pilih Alasan --</option>
                            <option value="Penjualan" {{ old('reason') == 'Penjualan' ? 'selected' : '' }}>Penjualan</option>
                            <option value="Retur" {{ old('reason') == 'Retur' ? 'selected' : '' }}>Retur</option>
                            <option value="Kerusakan" {{ old('reason') == 'Kerusakan' ? 'selected' : '' }}>Kerusakan</option>
                            <option value="Lain-lain" {{ old('reason') == 'Lain-lain' ? 'selected' : '' }}>Lain-lain</option>
                        </select>
                        @error('reason') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Catatan</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" name="notes" rows="4">{{ old('notes') }}</textarea>
                        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan
                        </button>
                        <a href="{{ route('stock-out.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Stok Masuk')

@section('content')
<div class="row mb-3">
    <div class="col-md-12">
        <a href="{{ route('stock-in.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Stok Masuk
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header bg-light">
        <h6 class="m-0">Daftar Stok Masuk</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Referensi</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>User</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stockIns as $item)
                    <tr>
                        <td>{{ $item->reference }}</td>
                        <td>{{ $item->product->name }}</td>
                        <td><span class="badge bg-success">{{ $item->quantity }}</span></td>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('stock-in.show', $item) }}" class="btn btn-sm btn-info" title="Lihat">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(auth()->user()->role === 'admin')
                            <form action="{{ route('stock-in.destroy', $item) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada stok masuk</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center">
            {{ $stockIns->links() }}
        </div>
    </div>
</div>
@endsection

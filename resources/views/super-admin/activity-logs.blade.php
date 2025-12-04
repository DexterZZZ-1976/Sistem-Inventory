@extends('layouts.app')

@section('title', 'Log Aktivitas Sistem')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="h4 mb-0">
                <i class="bi bi-clock-history"></i> Log Aktivitas Sistem
            </h2>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h5 class="mb-0">Riwayat Semua Transaksi Stok</h5>
        </div>
        <div class="card-body">
            @if ($activities->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="15%">Tanggal & Waktu</th>
                                <th width="15%">Tipe Aktivitas</th>
                                <th width="25%">Produk</th>
                                <th width="10%">Jumlah</th>
                                <th width="20%">Pengguna</th>
                                <th width="15%">Referensi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($activities as $activity)
                                <tr>
                                    <td>
                                        @if(is_string($activity->created_at))
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($activity->created_at)->format('d M Y') }}</small><br>
                                            <small>{{ \Carbon\Carbon::parse($activity->created_at)->format('H:i:s') }}</small>
                                        @else
                                            <small class="text-muted">{{ $activity->created_at->format('d M Y') }}</small><br>
                                            <small>{{ $activity->created_at->format('H:i:s') }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($activity->activity_type === 'Stok Masuk')
                                            <span class="badge bg-success">
                                                <i class="bi bi-arrow-down-circle"></i> Stok Masuk
                                            </span>
                                        @else
                                            <span class="badge bg-warning">
                                                <i class="bi bi-arrow-up-circle"></i> Stok Keluar
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ $activity->product_name }}</td>
                                    <td>
                                        <strong>{{ $activity->quantity }}</strong>
                                    </td>
                                    <td>
                                        <small>{{ $activity->user_name }}</small>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $activity->reference }}</small>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $activities->links() }}
                </div>
            @else
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> Belum ada aktivitas
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .table-hover tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.02);
    }
</style>
@endsection

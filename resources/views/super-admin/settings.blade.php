@extends('layouts.app')

@section('title', 'Pengaturan Sistem')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="h4 mb-0">
                <i class="bi bi-gear"></i> Pengaturan Sistem
            </h2>
        </div>
    </div>

    <!-- System Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stat-card stat-card-1 text-white border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">Total Pengguna</h6>
                            <h2 class="mb-0">{{ $totalUsers }}</h2>
                        </div>
                        <i class="bi bi-people-fill" style="font-size: 2.5rem; opacity: 0.4;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card stat-card-2 text-white border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">Super Admin</h6>
                            <h2 class="mb-0">{{ $superAdminUsers }}</h2>
                        </div>
                        <i class="bi bi-shield-check" style="font-size: 2.5rem; opacity: 0.4;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card stat-card-3 text-white border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">Admin</h6>
                            <h2 class="mb-0">{{ $adminUsers }}</h2>
                        </div>
                        <i class="bi bi-person-badge" style="font-size: 2.5rem; opacity: 0.4;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card stat-card-4 text-white border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">Warehouse</h6>
                            <h2 class="mb-0">{{ $warehouseUsers }}</h2>
                        </div>
                        <i class="bi bi-box-seam" style="font-size: 2.5rem; opacity: 0.4;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- User Management -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-people-fill"></i> Manajemen Pengguna
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Kelola semua pengguna sistem inventory</p>
                    <a href="{{ route('users.index') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-list"></i> Lihat Semua Pengguna
                    </a>
                    <a href="{{ route('super_admin.users.create') }}" class="btn btn-success btn-sm">
                        <i class="bi bi-person-plus"></i> Tambah Pengguna
                    </a>
                </div>
            </div>
        </div>

        <!-- Activity Logs -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history"></i> Log Aktivitas
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Pantau semua aktivitas transaksi stok sistem</p>
                    <a href="{{ route('super_admin.activity_logs') }}" class="btn btn-info btn-sm">
                        <i class="bi bi-clock-history"></i> Lihat Log Aktivitas
                    </a>
                </div>
            </div>
        </div>

        <!-- System Information -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle"></i> Informasi Sistem
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <td><strong>Aplikasi</strong></td>
                            <td>Sistem Inventory</td>
                        </tr>
                        <tr>
                            <td><strong>Versi</strong></td>
                            <td>1.0.0</td>
                        </tr>
                        <tr>
                            <td><strong>Framework</strong></td>
                            <td>Laravel 12</td>
                        </tr>
                        <tr>
                            <td><strong>Database</strong></td>
                            <td>MySQL</td>
                        </tr>
                        <tr>
                            <td><strong>Server</strong></td>
                            <td>{{ gethostname() }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Permissions Reference -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-lock"></i> Referensi Izin
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted"><strong>Super Admin</strong></small>
                        <p class="small mb-2">Akses penuh ke semua fitur sistem, termasuk manajemen user dan laporan</p>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted"><strong>Admin</strong></small>
                        <p class="small mb-2">Dapat mengelola produk, stok, laporan, dan menghapus user warehouse</p>
                    </div>
                    <div>
                        <small class="text-muted"><strong>Warehouse</strong></small>
                        <p class="small mb-0">Dapat mengelola produk dan transaksi stok (masuk/keluar)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .stat-card {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        min-height: 140px;
        display: flex;
        align-items: center;
    }

    .stat-card-1 {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .stat-card-2 {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .stat-card-3 {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }

    .stat-card-4 {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    }

    .stat-card .card-body {
        width: 100%;
    }

    .stat-card h6 {
        font-weight: 600;
        opacity: 0.95;
    }

    .stat-card h2 {
        font-weight: 700;
        font-size: 2.5rem;
    }
</style>
@endsection

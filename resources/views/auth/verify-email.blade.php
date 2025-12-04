@extends('layouts.app')

@section('title', 'Verifikasi Email')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body text-center py-5">
                <h4 class="mb-3">Verifikasi Email Anda</h4>
                <p class="text-muted">Terima kasih telah mendaftar. Silakan periksa email Anda untuk link verifikasi.</p>

                <form method="POST" action="{{ route('verification.send') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send"></i> Kirim Ulang Link Verifikasi
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-secondary">
                        <i class="bi bi-box-arrow-left"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

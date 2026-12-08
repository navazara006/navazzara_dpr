@extends('layout.user')

@section('title', '403 Akses Ditolak — Dapur Razka')

@section('content')
    <section class="py-5 my-4">
        <div class="container text-center">
            <div class="card p-5 mx-auto shadow-sm" style="max-width: 560px;">
                <div class="mb-3">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger bg-opacity-10 text-danger" style="width: 84px; height: 84px;">
                        <i class="bi bi-shield-exclamation fs-1"></i>
                    </span>
                </div>
                <h1 class="display-1 fw-bold text-danger mb-1">403</h1>
                <h3 class="fw-bold mb-3">Akses Ditolak</h3>
                <p class="text-secondary mb-4">
                    {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk mengakses halaman ini.' }}
                </p>
                <div>
                    <a href="{{ route('user.beranda') }}" class="btn btn-sun btn-lg px-4">
                        <i class="bi bi-house-door-fill me-2"></i>Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

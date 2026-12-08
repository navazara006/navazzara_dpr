@extends('layout.user')

@section('title', 'Daftar — Dapur Razka')

@section('content')
    <div class="row justify-content-center py-4">
        <div class="col-12 col-md-8 col-lg-5">
            <div class="card p-4 p-sm-5 shadow-sm">
                <div class="text-center mb-4">
                    <a href="{{ route('user.beranda') }}" class="text-decoration-none d-inline-block mb-2">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Dapur Razka" class="rounded-circle border shadow-sm" style="height: 68px; width: 68px; object-fit: cover;">
                    </a>
                    <h1 class="h4 fw-bold mb-1">Buat Akun Pembeli Baru</h1>
                    <p class="text-secondary small mb-0">Bergabung dengan Dapur Razka — Masakan Sunda Rumahan</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Contoh: Siti Pembeli"
                                required
                                autofocus
                                autocomplete="name"
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="siti@mail.test"
                                required
                                autocomplete="username"
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Minimal 8 karakter"
                                required
                                autocomplete="new-password"
                            >
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-shield-check"></i></span>
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                class="form-control @error('password_confirmation') is-invalid @enderror"
                                placeholder="Ulangi password"
                                required
                                autocomplete="new-password"
                            >
                            @error('password_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-sun btn-lg w-100 mb-3 shadow-sm">
                        <i class="bi bi-person-plus-fill me-1"></i> Daftar Sekarang (Sign Up)
                    </button>

                    <div class="text-center small text-secondary">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Sign In di sini</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

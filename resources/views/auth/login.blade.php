@extends('layout.user')

@section('title', 'Masuk — Dapur Razka')

@section('content')
    <div class="row justify-content-center py-4">
        <div class="col-12 col-md-7 col-lg-5">
            <div class="card p-4 p-sm-5 shadow-sm">
                <div class="text-center mb-4">
                    <a href="{{ route('user.beranda') }}" class="text-decoration-none d-inline-block mb-2">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Dapur Razka" class="rounded-circle border shadow-sm" style="height: 68px; width: 68px; object-fit: cover;">
                    </a>
                    <h1 class="h4 fw-bold mb-1">Selamat Datang Kembali</h1>
                    <p class="text-secondary small mb-0">Masuk ke akun Dapur Razka — Masakan Sunda Rumahan</p>
                </div>

                @if (session('status'))
                    <div class="alert alert-success small mb-3" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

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
                                placeholder="nama@email.com"
                                required
                                autofocus
                                autocomplete="username"
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <label for="password" class="form-label fw-semibold mb-1">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="small text-decoration-none">
                                    Lupa password?
                                </a>
                            @endif
                        </div>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="••••••••"
                                required
                                autocomplete="current-password"
                            >
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                        <label for="remember_me" class="form-check-label small text-secondary">
                            Ingat saya (Remember me)
                        </label>
                    </div>

                    <button type="submit" class="btn btn-sun btn-lg w-100 mb-3 shadow-sm">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                    </button>

                    <div class="text-center small text-secondary">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Daftar Sekarang (Sign Up)</a>
                    </div>
                </form>

                <hr class="my-4">

                <div class="p-3 rounded-3 border small" style="background-color: var(--sage-soft);">
                    <div class="fw-bold mb-1"><i class="bi bi-info-circle-fill me-1" style="color: var(--primary);"></i> Akun Demo Dapur Razka:</div>
                    <div class="d-flex justify-content-between">
                        <span><strong>Admin:</strong> <code>admin@dapurrazka.com</code></span>
                        <span>Pass: <code>password</code></span>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        <span><strong>Pembeli:</strong> <code>pembeli@dapurrazka.com</code></span>
                        <span>Pass: <code>password</code></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

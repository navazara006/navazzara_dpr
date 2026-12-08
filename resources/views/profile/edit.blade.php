@extends(Auth::user()->isAdmin() ? 'layout.admin' : 'layout.user')

@section('title', 'Profil Saya')
@section('subtitle', 'Kelola informasi akun, alamat email, dan keamanan password Anda')

@section('content')
    @if (session('status') === 'profile-updated')
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5 me-2"></i>
            <div>Informasi profil Anda berhasil diperbarui.</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if (session('status') === 'password-updated')
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm mb-4" role="alert">
            <i class="bi bi-shield-check fs-5 me-2"></i>
            <div>Password akun Anda berhasil diperbarui.</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Form Update Informasi Profil -->
        <div class="col-12 col-lg-6">
            <div class="card p-4 h-100">
                <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                    <div class="rounded-circle bg-warning text-dark fw-bold d-flex align-items-center justify-content-center fs-4" style="width: 54px; height: 54px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <h2 class="h5 fw-bold mb-0">Informasi Profil Pengguna</h2>
                        <small class="text-secondary">
                            Role Akun:
                            <span class="badge {{ $user->isAdmin() ? 'text-bg-danger' : 'text-bg-info' }}">
                                {{ strtoupper($user->role) }}
                            </span>
                        </small>
                    </div>
                </div>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $user->name) }}"
                            required
                            autofocus
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Alamat Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="no_hp" class="form-label fw-semibold">Nomor HP / WhatsApp</label>
                        <input
                            type="text"
                            id="no_hp"
                            name="no_hp"
                            class="form-control @error('no_hp') is-invalid @enderror"
                            value="{{ old('no_hp', $user->no_hp) }}"
                            placeholder="Contoh: 081234567890"
                        >
                        @error('no_hp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-sun px-4">
                        <i class="bi bi-check-lg me-1"></i> Simpan Perubahan Profil
                    </button>
                </form>
            </div>
        </div>

        <!-- Form Ubah Password -->
        <div class="col-12 col-lg-6">
            <div class="card p-4 h-100">
                <div class="mb-3 pb-3 border-bottom">
                    <h2 class="h5 fw-bold mb-1">
                        <i class="bi bi-key-fill text-warning me-1"></i> Ubah Password
                    </h2>
                    <small class="text-secondary">Gunakan kombinasi password yang kuat untuk menjaga keamanan akun.</small>
                </div>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-semibold">Password Saat Ini</label>
                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif"
                            autocomplete="current-password"
                        >
                        @if ($errors->updatePassword->has('current_password'))
                            <div class="invalid-feedback">{{ $errors->updatePassword->first('current_password') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="update_password" class="form-label fw-semibold">Password Baru</label>
                        <input
                            type="password"
                            id="update_password"
                            name="password"
                            class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif"
                            autocomplete="new-password"
                        >
                        @if ($errors->updatePassword->has('password'))
                            <div class="invalid-feedback">{{ $errors->updatePassword->first('password') }}</div>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password Baru</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            autocomplete="new-password"
                        >
                    </div>

                    <button type="submit" class="btn btn-accent px-4">
                        <i class="bi bi-shield-lock me-1"></i> Perbarui Password
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

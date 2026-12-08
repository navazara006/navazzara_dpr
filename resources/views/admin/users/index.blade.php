@extends('layout.admin')

@section('title', 'Data Pengguna')
@section('subtitle', 'Daftar akun penjual (admin) dan pembeli (user) terdaftar di Adit\'s Store')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="text-secondary small">
            Total: <strong>{{ $users->count() }}</strong> akun pengguna terdaftar
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 70px;">No</th>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th class="text-center">Role</th>
                        <th class="pe-3">Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $item)
                        <tr>
                            <td class="ps-3 text-secondary">{{ $loop->iteration }}</td>
                            <td class="fw-semibold">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-warning bg-opacity-25 text-warning-emphasis d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px;">
                                        {{ strtoupper(substr($item->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        {{ $item->name }}
                                        @if (Auth::id() === $item->id)
                                            <span class="badge text-bg-secondary ms-1">Anda</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>{{ $item->email }}</td>
                            <td class="text-center">
                                @if ($item->role === 'admin')
                                    <span class="badge rounded-pill text-bg-danger px-3 py-2">
                                        <i class="bi bi-shield-lock-fill me-1"></i> Admin
                                    </span>
                                @else
                                    <span class="badge rounded-pill text-bg-info px-3 py-2">
                                        <i class="bi bi-person-fill me-1"></i> User
                                    </span>
                                @endif
                            </td>
                            <td class="pe-3 text-secondary">
                                {{ $item->created_at?->format('d M Y, H:i') }} WIB
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-5">
                                Belum ada pengguna terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

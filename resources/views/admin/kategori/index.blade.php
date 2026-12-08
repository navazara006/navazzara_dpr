@extends('layout.admin')

@section('title', 'Manajemen Kategori Menu')
@section('subtitle', 'Kelola daftar kategori masakan beserta jumlah menu di dalamnya')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="text-secondary small">
            Total: <strong>{{ $kategori->count() }}</strong> kategori terdaftar
        </div>
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-sun">
            <i class="bi bi-plus-lg me-1"></i> + Tambah Kategori
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 70px;">No</th>
                        <th>Nama Kategori</th>
                        <th class="text-center">Jumlah Menu</th>
                        <th class="text-end pe-3" style="width: 190px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategori as $item)
                        <tr>
                            <td class="ps-3 text-secondary">{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $item->nama_kategori }}</td>
                            <td class="text-center">
                                <span class="badge rounded-pill text-bg-info px-3 py-2">
                                    {{ $item->produk_count }} Menu
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.kategori.edit', $item) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form
                                        action="{{ route('admin.kategori.destroy', $item) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('PERHATIAN: Menghapus kategori {{ addslashes($item->nama_kategori) }} juga akan menghapus {{ $item->produk_count }} produk di dalamnya (cascade). Lanjutkan?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-secondary py-5">
                                Belum ada kategori produk yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

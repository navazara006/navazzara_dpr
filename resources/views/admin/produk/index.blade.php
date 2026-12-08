@extends('layout.admin')

@section('title', 'Manajemen Daftar Menu')
@section('subtitle', 'Kelola seluruh daftar menu, porsi tersedia, dan harga di Dapur Razka')

@section('content')
    <div class="card p-3 mb-4">
        <div class="row g-2 align-items-center justify-content-between">
            <div class="col-12 col-lg-8">
                <form action="{{ route('admin.produk.index') }}" method="GET" class="row g-2">
                    <div class="col-12 col-sm-6">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input
                                type="text"
                                name="q"
                                class="form-control"
                                placeholder="Cari nama menu..."
                                value="{{ request('q') }}"
                            >
                        </div>
                    </div>
                    <div class="col-12 col-sm-4">
                        <select name="kategori" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach ($kategori as $kat)
                                <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-2 d-flex gap-1">
                        <button type="submit" class="btn btn-accent w-100">Filter</button>
                        @if (request('q') || request('kategori'))
                            <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary" title="Reset">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="col-12 col-lg-auto text-lg-end">
                <a href="{{ route('admin.produk.create') }}" class="btn btn-sun">
                    <i class="bi bi-plus-lg me-1"></i> + Tambah Menu
                </a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">No</th>
                        <th style="width: 80px;">Foto</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Status</th>
                        <th class="text-end pe-3" style="width: 210px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produk as $item)
                        <tr>
                            <td class="ps-3 text-secondary">{{ $produk->firstItem() + $loop->index }}</td>
                            <td>
                                <img src="{{ $item->gambar_url }}" alt="{{ $item->nama }}" class="table-thumb">
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $item->nama }}</div>
                                <small class="text-secondary d-block text-truncate" style="max-width: 260px;">
                                    {{ $item->deskripsi }}
                                </small>
                            </td>
                            <td>
                                <span class="badge rounded-pill text-bg-info">
                                    {{ $item->kategori->nama_kategori ?? '-' }}
                                </span>
                            </td>
                            <td class="fw-semibold">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td class="text-center fw-medium">{{ $item->stok }}</td>
                            <td class="text-center">
                                @if ($item->stok > 0)
                                    <span class="badge text-bg-success">Tersedia</span>
                                @else
                                    <span class="badge text-bg-danger">Habis</span>
                                @endif
                            </td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.produk.show', $item) }}" class="btn btn-sm btn-outline-secondary" title="Detail">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <a href="{{ route('admin.produk.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form
                                        action="{{ route('admin.produk.destroy', $item) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus produk {{ addslashes($item->nama) }}?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-5">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Data produk tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($produk->hasPages())
            <div class="card-footer bg-transparent py-3">
                {{ $produk->links() }}
            </div>
        @endif
    </div>
@endsection

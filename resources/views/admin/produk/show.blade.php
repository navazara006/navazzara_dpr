@extends('layout.admin')

@section('title', 'Detail Produk')
@section('subtitle', 'Informasi lengkap produk di katalog Adit\'s Store')

@section('content')
    <div class="card p-4">
        <div class="row g-4 align-items-start">
            <div class="col-12 col-md-4 text-center">
                <img
                    src="{{ $produk->gambar_url }}"
                    alt="{{ $produk->nama }}"
                    class="img-fluid rounded-3 border shadow-sm object-fit-cover w-100"
                    style="max-height: 340px;"
                >
            </div>

            <div class="col-12 col-md-8">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge rounded-pill text-bg-info px-3 py-2">
                        <i class="bi bi-tag-fill me-1"></i> {{ $produk->kategori->nama_kategori ?? '-' }}
                    </span>
                    @if ($produk->stok > 0)
                        <span class="badge rounded-pill text-bg-success px-3 py-2">
                            <i class="bi bi-check-circle me-1"></i> Tersedia ({{ $produk->stok }} pcs)
                        </span>
                    @else
                        <span class="badge rounded-pill text-bg-danger px-3 py-2">
                            <i class="bi bi-x-circle me-1"></i> Stok Habis
                        </span>
                    @endif
                </div>

                <h2 class="h3 fw-bold mb-2">{{ $produk->nama }}</h2>
                <div class="fs-3 fw-bold text-warning-emphasis mb-3">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </div>

                <div class="mb-4">
                    <h3 class="h6 fw-bold text-uppercase text-secondary">Deskripsi Produk</h3>
                    <p class="mb-0" style="line-height: 1.7;">{{ $produk->deskripsi }}</p>
                </div>

                <div class="row g-3 small text-secondary border-top pt-3 mb-4">
                    <div class="col-12 col-sm-6">
                        <strong>ID Produk:</strong> #{{ $produk->id }}
                    </div>
                    <div class="col-12 col-sm-6">
                        <strong>Terakhir Diperbarui:</strong> {{ $produk->updated_at?->format('d M Y, H:i') }} WIB
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                    <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-sun">
                        <i class="bi bi-pencil-square me-1"></i> Edit Produk
                    </a>
                    <form
                        action="{{ route('admin.produk.destroy', $produk) }}"
                        method="POST"
                        class="d-inline"
                        onsubmit="return confirm('Yakin ingin menghapus produk ini?');"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-trash me-1"></i> Hapus Produk
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

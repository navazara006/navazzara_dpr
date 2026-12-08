@extends('layout.user')

@section('title', 'Menu Favorit Saya')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Menu Favorit Saya</h1>
            <p class="text-secondary small mb-0">Daftar menu pilihan yang kamu simpan di Dapur Razka</p>
        </div>
        <a href="{{ route('user.katalog') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-grid me-1"></i> Lihat Daftar Menu
        </a>
    </div>

    <div class="row g-4">
        @forelse ($produkFavorit as $item)
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card product-card h-100 d-flex flex-column overflow-hidden">
                    <div class="position-relative">
                        <a href="{{ route('user.produk.show', $item) }}">
                            <img
                                src="{{ $item->gambar_url }}"
                                alt="{{ $item->nama }}"
                                class="card-img-top object-fit-cover"
                                style="aspect-ratio: 4/3;"
                            >
                        </a>
                        <span class="badge badge-ocean position-absolute top-0 start-0 m-3">
                            {{ $item->kategori->nama_kategori ?? '-' }}
                        </span>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <a href="{{ route('user.produk.show', $item) }}" class="text-decoration-none text-body">
                            <h2 class="h6 fw-bold mb-1 product-title-clamp">{{ $item->nama }}</h2>
                        </a>
                        <div class="fs-5 price-text mb-2">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </div>

                        <div class="small mb-3">
                            @if ($item->stok > 0)
                                <span class="badge rounded-pill text-bg-success-subtle text-success border border-success-subtle">
                                    Porsi Tersedia: {{ $item->stok }}
                                </span>
                            @else
                                <span class="badge rounded-pill text-bg-danger">Porsi Habis</span>
                            @endif
                        </div>

                        <div class="mt-auto d-flex flex-column gap-2">
                            <form action="{{ route('user.keranjang.tambah', $item) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sun btn-sm w-100" {{ $item->stok == 0 ? 'disabled' : '' }}>
                                    <i class="bi bi-bag-plus me-1"></i> Pesan Sekarang
                                </button>
                            </form>

                            <form action="{{ route('user.favorit.toggle', $item) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                    <i class="bi bi-trash me-1"></i> Hapus dari Favorit
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card p-5 text-center">
                    <i class="bi bi-heart fs-1 text-secondary mb-3"></i>
                    <h2 class="h5 fw-bold">Belum Ada Menu Favorit</h2>
                    <p class="text-secondary mb-4">Klik ikon hati pada menu di daftar menu untuk menyimpannya di sini.</p>
                    <div>
                        <a href="{{ route('user.katalog') }}" class="btn btn-sun px-4">
                            Lihat Daftar Menu
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
@endsection

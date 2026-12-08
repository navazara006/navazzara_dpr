@extends('layout.user')

@section('title', 'Daftar Menu')

@section('content')
    @php
        $favoritIds = session('favorit', []);
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 pb-3 soft-divider gap-3">
        <div>
            <span class="text-secondary small fw-semibold d-block">Dapur Razka • Masakan Sunda Rumahan</span>
            <h1 class="h2 fw-bold mb-0">Daftar <em>Menu</em></h1>
        </div>

        <!-- Filter Pill Kategori -->
        <div class="d-flex flex-wrap gap-2">
            <a
                href="{{ route('user.katalog', array_filter(['q' => request('q'), 'urut' => request('urut')])) }}"
                class="btn btn-sm rounded-pill px-3 {{ !request('kategori') ? 'btn-sun' : 'btn-outline-secondary' }}"
            >
                Semua Menu
            </a>
            @foreach ($kategori as $kat)
                <a
                    href="{{ route('user.katalog', array_filter(['kategori' => $kat->id, 'q' => request('q'), 'urut' => request('urut')])) }}"
                    class="btn btn-sm rounded-pill px-3 {{ request('kategori') == $kat->id ? 'btn-sun' : 'btn-outline-secondary' }}"
                >
                    {{ $kat->nama_kategori }} ({{ $kat->produk_count }})
                </a>
            @endforeach
        </div>
    </div>

    <!-- Bar Pencarian & Pengurutan -->
    <div class="card p-3 mb-4">
        <form action="{{ route('user.katalog') }}" method="GET" class="row g-2 align-items-center">
            @if (request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif

            <div class="col-12 col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input
                        type="text"
                        name="q"
                        class="form-control"
                        placeholder="Cari menu (contoh: Nila Cobek, Ayam Bakar, Nasi Goreng)..."
                        value="{{ request('q') }}"
                    >
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-4">
                <select name="urut" class="form-select" onchange="this.form.submit()">
                    <option value="terbaru" {{ request('urut', 'terbaru') === 'terbaru' ? 'selected' : '' }}>Urutkan: Terbaru</option>
                    <option value="termurah" {{ request('urut') === 'termurah' ? 'selected' : '' }}>Harga: Termurah → Termahal</option>
                    <option value="termahal" {{ request('urut') === 'termahal' ? 'selected' : '' }}>Harga: Termahal → Termurah</option>
                </select>
            </div>

            <div class="col-12 col-sm-6 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-sun flex-grow-1">Cari</button>
                @if (request('q') || request('kategori') || request('urut'))
                    <a href="{{ route('user.katalog') }}" class="btn btn-outline-secondary px-3" title="Reset Filter">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Grid 4 Kolom Kartu Menu -->
    <div class="row g-4">
        @forelse ($produk as $item)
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
                        <span class="badge badge-ocean position-absolute" style="top: 12px; left: 12px;">
                            {{ $item->kategori->nama_kategori ?? '-' }}
                        </span>

                        <!-- Badge Rating Bintang Kecil -->
                        <span class="badge-rating position-absolute" style="bottom: 10px; left: 12px;">
                            <i class="bi bi-star-fill star-gold"></i>
                            @if ($item->ulasan_count > 0)
                                {{ number_format($item->ulasan_avg_rating, 1) }}
                                <span class="fw-normal text-secondary">({{ $item->ulasan_count }})</span>
                            @else
                                <span class="fw-normal text-secondary">Baru</span>
                            @endif
                        </span>

                        @if (!Auth::check() || !Auth::user()->isAdmin())
                            <form action="{{ route('user.favorit.toggle', $item) }}" method="POST" class="position-absolute" style="top: 10px; right: 10px;">
                                @csrf
                                <button type="submit" class="fav-btn" title="Simpan ke Favorit">
                                    @if (in_array($item->id, $favoritIds))
                                        <i class="bi bi-heart-fill text-danger"></i>
                                    @else
                                        <i class="bi bi-heart"></i>
                                    @endif
                                </button>
                            </form>
                        @endif
                    </div>

                    <div class="card-body d-flex flex-column p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            @if ($item->stok > 0)
                                <span class="badge rounded-pill text-bg-success-subtle text-success border border-success-subtle">
                                    Porsi Tersedia: {{ $item->stok }}
                                </span>
                            @else
                                <span class="badge rounded-pill text-bg-danger">
                                    Habis
                                </span>
                            @endif
                        </div>

                        <a href="{{ route('user.produk.show', $item) }}" class="text-decoration-none">
                            <h2 class="h6 fw-bold mb-1 product-title-clamp">{{ $item->nama }}</h2>
                        </a>
                        <p class="text-secondary small text-truncate mb-2">{{ $item->deskripsi }}</p>

                        <div class="fs-5 price-text mb-3">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </div>

                        <div class="mt-auto">
                            @if (!Auth::check() || !Auth::user()->isAdmin())
                                <form action="{{ route('user.keranjang.tambah', $item) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sun btn-sm w-100 py-2" {{ $item->stok == 0 ? 'disabled' : '' }}>
                                        @if ($item->stok > 0)
                                            <i class="bi bi-bag-plus"></i> Pesan Sekarang
                                        @else
                                            Porsi Habis
                                        @endif
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('user.produk.show', $item) }}" class="btn btn-outline-accent btn-sm w-100 py-2">
                                    Lihat Detail
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card p-5 text-center">
                    <h3 class="h4 fw-bold">Menu Tidak <em>Ditemukan</em></h3>
                    <p class="text-secondary mb-3">Coba gunakan kata kunci pencarian atau filter kategori yang lain.</p>
                    <div>
                        <a href="{{ route('user.katalog') }}" class="btn btn-sun px-4">Reset Daftar Menu</a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if ($produk->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $produk->links() }}
        </div>
    @endif
@endsection

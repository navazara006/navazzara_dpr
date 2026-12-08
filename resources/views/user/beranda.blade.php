@extends('layout.user')

@section('title', 'Beranda — Masakan Sunda Rumahan')

@section('content')
    @php
        $favoritIds = session('favorit', []);
    @endphp

    <!-- Hero Section Organik -->
    <div class="hero-organic p-4 p-lg-5 mb-5">
        <div class="row align-items-center g-4">
            <div class="col-12 col-lg-7">
                <span class="sage-pill mb-3">
                    <i class="bi bi-award-fill"></i> Menu Ayam Paling Sering Dipesan
                </span>
                <h1 class="display-5 fw-bold mb-3" style="line-height: 1.15;">
                    Nikmatnya <em>Masakan Sunda</em> Rumahan di Dapur Razka
                </h1>
                <p class="text-secondary mb-4" style="font-size: 0.98rem; max-width: 540px;">
                    Sajian nasi hangat dengan olahan ikan nila, ayam bumbu rempah, lalab segar, sambel dadak, hingga nasi goreng cikur khas Sunda. Masak segar setiap hari, siap dipesan langsung ke WhatsApp.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('user.katalog') }}" class="btn btn-sun btn-lg px-4">
                        <i class="bi bi-bag-heart-fill"></i> Pesan Sekarang
                    </a>
                    @if (!Auth::check() || !Auth::user()->isAdmin())
                        <a href="{{ route('user.favorit') }}" class="btn btn-outline-secondary btn-lg px-4">
                            <i class="bi bi-heart"></i> Favorit ({{ count($favoritIds) }})
                        </a>
                    @endif
                </div>
            </div>

            <div class="col-12 col-lg-5">
                @if ($produkUnggulan)
                    <div class="card p-3 mx-auto border-0" style="max-width: 350px;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge badge-ocean px-3 py-2">
                                <i class="bi bi-fire me-1"></i> Menu Ayam Favorit
                            </span>
                            @if ($produkUnggulan->ulasan_count > 0)
                                <span class="badge-rating">
                                    <i class="bi bi-star-fill star-gold"></i>
                                    {{ number_format($produkUnggulan->ulasan_avg_rating, 1) }}
                                </span>
                            @endif
                        </div>

                        <img
                            src="{{ $produkUnggulan->gambar_url }}"
                            alt="{{ $produkUnggulan->nama }}"
                            class="img-fluid rounded-4 object-fit-cover mb-3"
                            style="aspect-ratio: 4/3;"
                        >

                        <h3 class="h5 fw-bold mb-1">{{ $produkUnggulan->nama }}</h3>
                        <p class="text-secondary small mb-3" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            {{ $produkUnggulan->deskripsi }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center">
                            <div class="price-text fs-5">
                                Rp {{ number_format($produkUnggulan->harga, 0, ',', '.') }}
                            </div>
                            <a href="{{ route('user.produk.show', $produkUnggulan) }}" class="btn btn-sm btn-sun px-3">
                                Pesan Sekarang <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- 3 Kartu Pintasan Kategori -->
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-end mb-3 pb-2 soft-divider">
            <div>
                <span class="text-secondary small fw-semibold d-block">Pilihan Hidangan</span>
                <h2 class="h3 fw-bold mb-0">Kategori <em>Menu</em></h2>
            </div>
            <span class="sage-pill">{{ $kategori->count() }} Kategori</span>
        </div>

        <div class="row g-3">
            @foreach ($kategori as $kat)
                @php
                    $ikon = match($kat->nama_kategori) {
                        'Menu Ikan' => 'bi-water',
                        'Menu Ayam' => 'bi-fire',
                        default => 'bi-egg-fried',
                    };
                @endphp
                <div class="col-12 col-md-4">
                    <a href="{{ route('user.katalog', ['kategori' => $kat->id]) }}" class="text-decoration-none">
                        <div class="card product-card p-3 h-100">
                            <div class="d-flex align-items-center gap-3">
                                <div class="d-flex align-items-center justify-content-center rounded-4 flex-shrink-0"
                                     style="width: 52px; height: 52px; background-color: var(--sage-soft); color: var(--primary);">
                                    <i class="bi {{ $ikon }} fs-4"></i>
                                </div>
                                <div class="flex-grow-1 overflow-hidden">
                                    <h3 class="h5 fw-bold mb-0 text-truncate">{{ $kat->nama_kategori }}</h3>
                                    <span class="text-secondary small">{{ $kat->produk_count }} menu tersedia</span>
                                </div>
                                <span class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 34px; height: 34px;">
                                    <i class="bi bi-arrow-right"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Menu Pilihan -->
    <div>
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 pb-2 soft-divider gap-2">
            <div>
                <span class="text-secondary small fw-semibold d-block">Sajian Rumahan</span>
                <h2 class="h3 fw-bold mb-0">Menu <em>Pilihan</em></h2>
            </div>
            <a href="{{ route('user.katalog') }}" class="btn btn-outline-accent btn-sm px-3">
                Lihat Semua Menu <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse ($produkTerbaru as $item)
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
                            @if ($item->ulasan_count > 0)
                                <span class="badge-rating position-absolute" style="bottom: 10px; left: 12px;">
                                    <i class="bi bi-star-fill star-gold"></i>
                                    {{ number_format($item->ulasan_avg_rating, 1) }}
                                    <span class="fw-normal text-secondary">({{ $item->ulasan_count }})</span>
                                </span>
                            @endif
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
                            <div class="mb-1">
                                @if ($item->stok > 0)
                                    <small class="text-success fw-semibold">
                                        <i class="bi bi-check-circle-fill"></i> Porsi Tersedia: {{ $item->stok }}
                                    </small>
                                @else
                                    <small class="text-danger fw-semibold">
                                        <i class="bi bi-x-circle-fill"></i> Porsi Habis
                                    </small>
                                @endif
                            </div>

                            <a href="{{ route('user.produk.show', $item) }}" class="text-decoration-none">
                                <h3 class="h6 fw-bold mb-2 product-title-clamp">{{ $item->nama }}</h3>
                            </a>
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
                    <div class="card p-5 text-center text-secondary">
                        Belum ada menu yang tersedia saat ini.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection

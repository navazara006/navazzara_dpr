@extends('layout.user')

@section('title', $produk->nama)

@section('content')
    @php
        $favoritIds = session('favorit', []);
        $isFavorit = in_array($produk->id, $favoritIds);
        $rata = $rataRating ? round($rataRating, 1) : 0;
    @endphp

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('user.beranda') }}" class="text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('user.katalog') }}" class="text-decoration-none">Daftar Menu</a></li>
            @if ($produk->kategori)
                <li class="breadcrumb-item">
                    <a href="{{ route('user.katalog', ['kategori' => $produk->kategori_produk_id]) }}" class="text-decoration-none">
                        {{ $produk->kategori->nama_kategori }}
                    </a>
                </li>
            @endif
            <li class="breadcrumb-item active" aria-current="page">{{ $produk->nama }}</li>
        </ol>
    </nav>

    <!-- Detail Menu Utama -->
    <div class="card p-4 mb-5">
        <div class="row g-4 align-items-start">
            <div class="col-12 col-md-5">
                <img
                    src="{{ $produk->gambar_url }}"
                    alt="{{ $produk->nama }}"
                    class="img-fluid rounded-4 border w-100 object-fit-cover shadow-sm"
                    style="aspect-ratio: 4/3;"
                >
            </div>

            <div class="col-12 col-md-7">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge badge-ocean px-3 py-2">
                        <i class="bi bi-tag-fill me-1"></i> {{ $produk->kategori->nama_kategori ?? '-' }}
                    </span>
                    @if ($produk->stok > 0)
                        <span class="badge rounded-pill text-bg-success px-3 py-2">
                            <i class="bi bi-check-circle-fill me-1"></i> Porsi Tersedia: {{ $produk->stok }}
                        </span>
                    @else
                        <span class="badge rounded-pill text-bg-danger px-3 py-2">
                            <i class="bi bi-x-circle-fill me-1"></i> Porsi Habis
                        </span>
                    @endif
                </div>

                <h1 class="h2 fw-bold mb-2">{{ $produk->nama }}</h1>

                <!-- Ringkasan Rating Bintang -->
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="d-inline-flex align-items-center gap-1">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="bi {{ $i <= round($rata) ? 'bi-star-fill star-gold' : 'bi-star text-secondary' }}"></i>
                        @endfor
                    </div>
                    @if ($jumlahUlasan > 0)
                        <span class="fw-bold">{{ number_format($rata, 1) }} / 5.0</span>
                        <span class="text-secondary small">({{ $jumlahUlasan }} ulasan)</span>
                    @else
                        <span class="text-secondary small">Belum ada ulasan</span>
                    @endif
                </div>

                <div class="display-6 fw-bold price-text mb-4">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </div>

                <div class="mb-4">
                    <h2 class="h6 fw-bold text-uppercase text-secondary">Deskripsi Menu</h2>
                    <p class="mb-0" style="line-height: 1.75;">{{ $produk->deskripsi }}</p>
                </div>

                <hr class="my-4">

                @if (!Auth::check() || !Auth::user()->isAdmin())
                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-sm-8">
                            <form action="{{ route('user.keranjang.tambah', $produk) }}" method="POST" class="row g-2 align-items-end">
                                @csrf
                                <div class="col-4">
                                    <label for="qty" class="form-label small fw-semibold mb-1">Jumlah Porsi</label>
                                    <input
                                        type="number"
                                        name="qty"
                                        id="qty"
                                        class="form-control"
                                        value="1"
                                        min="1"
                                        max="{{ max(1, $produk->stok) }}"
                                        {{ $produk->stok == 0 ? 'disabled' : '' }}
                                    >
                                </div>
                                <div class="col-8">
                                    <button type="submit" class="btn btn-sun w-100 py-2" {{ $produk->stok == 0 ? 'disabled' : '' }}>
                                        <i class="bi bi-bag-plus-fill me-1"></i> Pesan Sekarang
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="col-12 col-sm-4">
                            <form action="{{ route('user.favorit.toggle', $produk) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-accent w-100 py-2">
                                    @if ($isFavorit)
                                        <i class="bi bi-heart-fill text-danger me-1"></i> Di Favorit
                                    @else
                                        <i class="bi bi-heart me-1"></i> Favoritkan
                                    @endif
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-sun px-4">
                        <i class="bi bi-pencil-square me-1"></i> Kelola Menu di Panel Admin
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Bagian Ulasan & Rating Bintang -->
    <div class="row g-4 mb-5">
        <div class="col-12 col-lg-5">
            <div class="card p-4 h-100">
                <h2 class="h4 fw-bold mb-1">Rating &amp; <em>Ulasan</em></h2>
                <p class="text-secondary small mb-3">Bagikan pengalamanmu menikmati {{ $produk->nama }}</p>

                <div class="p-3 rounded-4 mb-4 d-flex align-items-center gap-3" style="background-color: var(--sage-soft);">
                    <div class="display-5 fw-bold price-text mb-0">
                        {{ $jumlahUlasan > 0 ? number_format($rata, 1) : '0.0' }}
                    </div>
                    <div>
                        <div class="mb-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= round($rata) ? 'bi-star-fill star-gold' : 'bi-star text-secondary' }}"></i>
                            @endfor
                        </div>
                        <small class="text-secondary">
                            {{ $jumlahUlasan > 0 ? number_format($rata, 1) . ' / 5.0 dari ' . $jumlahUlasan . ' ulasan' : 'Jadilah yang pertama mengulas menu ini' }}
                        </small>
                    </div>
                </div>

                @auth
                    <form action="{{ route('user.ulasan.store', $produk) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="rating" class="form-label fw-semibold">Pilih Rating Bintang</label>
                            <select name="rating" id="rating" class="form-select @error('rating') is-invalid @enderror" required>
                                <option value="5" {{ old('rating', 5) == 5 ? 'selected' : '' }}>★★★★★ (5 - Sangat Enak)</option>
                                <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>★★★★☆ (4 - Enak)</option>
                                <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>★★★☆☆ (3 - Cukup Enak)</option>
                                <option value="2" {{ old('rating') == 2 ? 'selected' : '' }}>★★☆☆☆ (2 - Kurang)</option>
                                <option value="1" {{ old('rating') == 1 ? 'selected' : '' }}>★☆☆☆☆ (1 - Sangat Kurang)</option>
                            </select>
                            @error('rating')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="komentar" class="form-label fw-semibold">Komentar Anda</label>
                            <textarea
                                name="komentar"
                                id="komentar"
                                rows="3"
                                class="form-control @error('komentar') is-invalid @enderror"
                                placeholder="Ceritakan rasa masakan, sambel, atau porsinya..."
                                required
                            >{{ old('komentar') }}</textarea>
                            @error('komentar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-sun w-100">
                            <i class="bi bi-send-fill"></i> Kirim Ulasan
                        </button>
                    </form>
                @else
                    <div class="p-4 rounded-4 text-center border" style="background-color: var(--bg);">
                        <i class="bi bi-chat-square-heart fs-2 mb-2 d-block" style="color: var(--primary);"></i>
                        <p class="small text-secondary mb-3">Ingin memberi rating dan ulasan untuk menu ini?</p>
                        <a href="{{ route('login') }}" class="btn btn-sun px-4">
                            <i class="bi bi-box-arrow-in-right"></i> Login untuk memberi ulasan
                        </a>
                    </div>
                @endauth
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 soft-divider">
                    <h3 class="h5 fw-bold mb-0">Ulasan Pembeli</h3>
                    <span class="sage-pill">{{ $jumlahUlasan }} Ulasan</span>
                </div>

                @forelse ($produk->ulasan as $ulasan)
                    <div class="pb-3 mb-3 {{ !$loop->last ? 'soft-divider' : '' }}">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div>
                                <div class="fw-bold">{{ $ulasan->user->name ?? 'Pelanggan' }}</div>
                                <div>
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="bi {{ $i <= $ulasan->rating ? 'bi-star-fill star-gold' : 'bi-star text-secondary' }} small"></i>
                                    @endfor
                                </div>
                            </div>
                            <small class="text-secondary">
                                {{ $ulasan->created_at?->format('d M Y, H:i') }}
                            </small>
                        </div>
                        <p class="mb-0 mt-2 text-body">{{ $ulasan->komentar }}</p>
                    </div>
                @empty
                    <div class="text-center text-secondary py-5">
                        <i class="bi bi-star fs-1 d-block mb-2 opacity-50"></i>
                        Belum ada ulasan untuk menu ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Menu Serupa -->
    @if ($produkSerupa->isNotEmpty())
        <div>
            <h2 class="h4 fw-bold mb-3">Menu Serupa di {{ $produk->kategori->nama_kategori ?? 'Kategori Ini' }}</h2>
            <div class="row g-4">
                @foreach ($produkSerupa as $item)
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
                                @if ($item->ulasan_count > 0)
                                    <span class="badge-rating position-absolute" style="bottom: 10px; left: 10px;">
                                        <i class="bi bi-star-fill star-gold"></i>
                                        {{ number_format($item->ulasan_avg_rating, 1) }}
                                    </span>
                                @endif
                            </div>
                            <div class="card-body d-flex flex-column">
                                <a href="{{ route('user.produk.show', $item) }}" class="text-decoration-none text-body">
                                    <h3 class="h6 fw-bold mb-1 product-title-clamp">{{ $item->nama }}</h3>
                                </a>
                                <div class="fw-bold price-text mb-3">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </div>
                                <div class="mt-auto">
                                    <a href="{{ route('user.produk.show', $item) }}" class="btn btn-sm btn-outline-accent w-100">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection

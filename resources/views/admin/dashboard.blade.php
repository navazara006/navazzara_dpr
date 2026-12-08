@extends('layout.admin')

@section('title', 'Dashboard Admin')
@section('subtitle', 'Ringkasan daftar menu, porsi tersedia, dan penjualan di Dapur Razka')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 p-3 border-start border-4 border-warning">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary small fw-semibold text-uppercase">Total Menu</div>
                        <div class="fs-2 fw-bold mt-1">{{ $totalProduk }}</div>
                        <small class="text-secondary">Menu terdaftar</small>
                    </div>
                    <div class="rounded-3 p-3 bg-warning bg-opacity-25 text-warning-emphasis">
                        <i class="bi bi-box-seam-fill fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 p-3 border-start border-4 border-success">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary small fw-semibold text-uppercase">Menu Tersedia</div>
                        <div class="fs-2 fw-bold mt-1 text-success">{{ $produkTersedia }}</div>
                        <small class="text-secondary">Porsi lebih dari 0</small>
                    </div>
                    <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success">
                        <i class="bi bi-check-circle-fill fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 p-3 border-start border-4 border-danger">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary small fw-semibold text-uppercase">Menu Habis</div>
                        <div class="fs-2 fw-bold mt-1 text-danger">{{ $produkHabis }}</div>
                        <small class="text-secondary">Porsi kosong (0)</small>
                    </div>
                    <div class="rounded-3 p-3 bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-exclamation-octagon-fill fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 p-3 border-start border-4 border-info">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary small fw-semibold text-uppercase">Total Kategori</div>
                        <div class="fs-2 fw-bold mt-1 text-info">{{ $totalKategori }}</div>
                        <small class="text-secondary">Kategori menu aktif</small>
                    </div>
                    <div class="rounded-3 p-3 bg-info bg-opacity-10 text-info">
                        <i class="bi bi-tags-fill fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card p-3 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="h6 fw-bold mb-1">Aksi Cepat Penjual</h2>
                <p class="text-secondary small mb-0">Kelola katalog produk dan kategori toko dengan cepat.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.produk.create') }}" class="btn btn-sun">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Produk Baru
                </a>
                <a href="{{ route('admin.kategori.create') }}" class="btn btn-accent">
                    <i class="bi bi-folder-plus me-1"></i> Tambah Kategori
                </a>
                <a href="{{ route('admin.penjualan.index') }}" class="btn btn-outline-accent">
                    <i class="bi bi-receipt-cutoff me-1"></i> Lihat Data Penjualan ({{ $totalPenjualan ?? 0 }})
                </a>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-list-ul me-1"></i> Lihat Semua Produk
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-transparent py-3 d-flex justify-content-between align-items-center">
                    <h3 class="h6 fw-bold mb-0">
                        <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>
                        Pantauan Stok Menipis / Habis (Stok &le; 5)
                    </h3>
                    <a href="{{ route('admin.produk.index') }}" class="small text-decoration-none">Kelola</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Produk</th>
                                    <th>Kategori</th>
                                    <th class="text-center">Sisa Stok</th>
                                    <th class="text-end pe-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($stokMenipis as $item)
                                    <tr>
                                        <td class="ps-3 fw-medium">{{ $item->nama }}</td>
                                        <td>
                                            <span class="badge text-bg-secondary">{{ $item->kategori->nama_kategori ?? '-' }}</span>
                                        </td>
                                        <td class="text-center">
                                            @if ($item->stok == 0)
                                                <span class="badge text-bg-danger">Habis (0)</span>
                                            @else
                                                <span class="badge text-bg-warning">{{ $item->stok }} pcs</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-3">
                                            <a href="{{ route('admin.produk.edit', $item) }}" class="btn btn-sm btn-outline-primary">
                                                Update Stok
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-secondary py-4">
                                            Semua produk memiliki stok yang aman (&gt; 5).
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-transparent py-3 d-flex justify-content-between align-items-center">
                    <h3 class="h6 fw-bold mb-0">
                        <i class="bi bi-clock-history text-info me-1"></i>
                        Produk Terbaru Ditambahkan
                    </h3>
                    <a href="{{ route('admin.produk.index') }}" class="small text-decoration-none">Semua Produk</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Produk</th>
                                    <th>Harga</th>
                                    <th class="text-end pe-3">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($produkTerbaru as $item)
                                    <tr>
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="{{ $item->gambar_url }}" alt="{{ $item->nama }}" class="table-thumb" style="width: 40px; height: 40px;">
                                                <div>
                                                    <div class="fw-medium">{{ $item->nama }}</div>
                                                    <small class="text-secondary">{{ $item->kategori->nama_kategori ?? '-' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="fw-semibold">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                        <td class="text-end pe-3">
                                            <a href="{{ route('admin.produk.show', $item) }}" class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-secondary py-4">
                                            Belum ada produk terdaftar.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

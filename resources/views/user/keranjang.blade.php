@extends('layout.user')

@section('title', 'Keranjang Pesanan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Keranjang Pesanan</h1>
            <p class="text-secondary small mb-0">Periksa kembali daftar menu pilihanmu sebelum checkout</p>
        </div>
        <a href="{{ route('user.katalog') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Tambah Menu Lain
        </a>
    </div>

    @if (count($items) > 0)
        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <div class="card overflow-hidden">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-3">Menu</th>
                                    <th>Harga Satuan</th>
                                    <th class="text-center" style="width: 170px;">Jumlah</th>
                                    <th>Subtotal</th>
                                    <th class="text-end pe-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $row)
                                    @php
                                        $produk = $row['produk'];
                                        $qty = $row['qty'];
                                        $subtotal = $row['subtotal'];
                                    @endphp
                                    <tr>
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <img
                                                    src="{{ $produk->gambar_url }}"
                                                    alt="{{ $produk->nama }}"
                                                    class="rounded-3 border object-fit-cover"
                                                    style="width: 64px; height: 64px;"
                                                >
                                                <div>
                                                    <a href="{{ route('user.produk.show', $produk) }}" class="fw-bold text-decoration-none text-body d-block">
                                                        {{ $produk->nama }}
                                                    </a>
                                                    <span class="badge badge-ocean">{{ $produk->kategori->nama_kategori ?? '-' }}</span>
                                                    <small class="text-secondary d-block mt-1">Porsi Tersedia: {{ $produk->stok }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="fw-medium">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                                        <td>
                                            <div class="d-flex align-items-center justify-content-center gap-1">
                                                <form action="{{ route('user.keranjang.update', $produk) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="qty" value="{{ $qty - 1 }}">
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary px-2">
                                                        <i class="bi bi-dash"></i>
                                                    </button>
                                                </form>

                                                <span class="fw-bold px-2">{{ $qty }}</span>

                                                <form action="{{ route('user.keranjang.update', $produk) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="qty" value="{{ $qty + 1 }}">
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary px-2" {{ $qty >= $produk->stok ? 'disabled' : '' }}>
                                                        <i class="bi bi-plus"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                        <td class="fw-bold price-text">
                                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                                        </td>
                                        <td class="text-end pe-3">
                                            <form action="{{ route('user.keranjang.hapus', $produk) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus dari keranjang">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="card p-4">
                    <h2 class="h5 fw-bold mb-3">Ringkasan Pesanan</h2>

                    <div class="d-flex justify-content-between mb-2 text-secondary">
                        <span>Total Porsi</span>
                        <span>{{ array_sum(session('keranjang', [])) }} porsi</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 text-secondary">
                        <span>Konfirmasi Pesanan</span>
                        <span class="text-success fw-semibold">Langsung via WhatsApp</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold">Total Pembayaran</span>
                        <span class="fs-4 fw-bold price-text">
                            Rp {{ number_format($totalHarga, 0, ',', '.') }}
                        </span>
                    </div>

                    <form action="{{ route('user.keranjang.checkout') }}" method="POST" onsubmit="return confirm('Lanjutkan proses Checkout pesanan ini?');">
                        @csrf
                        <button type="submit" class="btn btn-sun btn-lg w-100 shadow-sm">
                            <i class="bi bi-bag-check-fill me-1"></i> Checkout Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @else
        <div class="card p-5 text-center">
            <i class="bi bi-bag-x fs-1 text-secondary mb-3"></i>
            <h2 class="h5 fw-bold">Keranjang Pesanan Masih Kosong</h2>
            <p class="text-secondary mb-4">Yuk, pilih masakan Sunda favoritmu di daftar menu Dapur Razka!</p>
            <div>
                <a href="{{ route('user.katalog') }}" class="btn btn-sun px-4">
                    <i class="bi bi-egg-fried me-1"></i> Pesan Sekarang
                </a>
            </div>
        </div>
    @endif
@endsection

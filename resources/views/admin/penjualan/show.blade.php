@extends('layout.admin')

@section('title', 'Detail Transaksi Penjualan')
@section('subtitle', 'Rincian nota pembelian #' . $penjualan->kode_transaksi)

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.penjualan.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Penjualan
        </a>
    </div>

    <div class="card p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start border-bottom pb-3 mb-4 gap-3">
            <div>
                <span class="badge rounded-pill text-bg-success mb-2">
                    <i class="bi bi-check-circle-fill me-1"></i> Transaksi {{ $penjualan->status }}
                </span>
                <h2 class="h4 fw-bold mb-1">{{ $penjualan->kode_transaksi }}</h2>
                <div class="text-secondary small">
                    Tanggal Checkout: {{ $penjualan->created_at?->format('d M Y, H:i') }} WIB
                </div>
            </div>

            <div class="text-md-end">
                <div class="small text-secondary text-uppercase fw-semibold">Informasi Pembeli</div>
                <div class="fw-bold">{{ $penjualan->user->name ?? '-' }}</div>
                <div class="small text-secondary">{{ $penjualan->user->email ?? '-' }}</div>
            </div>
        </div>

        <div class="table-responsive mb-4">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga Satuan</th>
                        <th class="text-center">Jumlah Beli</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($penjualan->details as $detail)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if ($detail->produk)
                                        <img src="{{ $detail->produk->gambar_url }}" alt="{{ $detail->produk->nama }}" class="table-thumb" style="width: 44px; height: 44px;">
                                    @endif
                                    <span class="fw-semibold">{{ $detail->produk->nama ?? 'Produk tidak tersedia' }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge text-bg-info">{{ $detail->produk->kategori->nama_kategori ?? '-' }}</span>
                            </td>
                            <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                            <td class="text-center fw-bold">{{ $detail->jumlah }} pcs</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5" class="text-end fs-6">Total Pembayaran:</th>
                        <th class="text-end fs-5 fw-bold text-warning-emphasis">
                            Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection

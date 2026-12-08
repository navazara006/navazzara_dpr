@extends('layout.admin')

@section('title', 'Data Transaksi Penjualan')
@section('subtitle', 'Daftar seluruh transaksi pesanan pelanggan di Dapur Razka')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6">
            <div class="card p-3 border-start border-4 border-warning">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary small fw-semibold text-uppercase">Total Transaksi Penjualan</div>
                        <div class="fs-3 fw-bold mt-1">{{ $totalTransaksi }} Transaksi</div>
                    </div>
                    <div class="rounded-3 p-3 bg-warning bg-opacity-25 text-warning-emphasis">
                        <i class="bi bi-receipt-cutoff fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6">
            <div class="card p-3 border-start border-4 border-success">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary small fw-semibold text-uppercase">Total Pendapatan Penjualan</div>
                        <div class="fs-3 fw-bold mt-1 text-success">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                    </div>
                    <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success">
                        <i class="bi bi-cash-stack fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card p-3 mb-4">
        <form action="{{ route('admin.penjualan.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-sm-8 col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input
                        type="text"
                        name="q"
                        class="form-control"
                        placeholder="Cari kode transaksi atau nama pembeli..."
                        value="{{ request('q') }}"
                    >
                </div>
            </div>
            <div class="col-12 col-sm-4 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-accent px-4">Cari</button>
                @if (request('q'))
                    <a href="{{ route('admin.penjualan.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">No</th>
                        <th>Kode Transaksi</th>
                        <th>Nama Pembeli</th>
                        <th>Rincian Produk Dibeli</th>
                        <th>Total Pembayaran</th>
                        <th class="text-center">Status</th>
                        <th>Tanggal Transaksi</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($penjualan as $item)
                        <tr>
                            <td class="ps-3 text-secondary">{{ $penjualan->firstItem() + $loop->index }}</td>
                            <td>
                                <span class="fw-bold text-info-emphasis">{{ $item->kode_transaksi }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $item->user->name ?? 'Pembeli' }}</div>
                                <small class="text-secondary">{{ $item->user->email ?? '-' }}</small>
                            </td>
                            <td>
                                <ul class="list-unstyled mb-0 small">
                                    @foreach ($item->details as $detail)
                                        <li>
                                            <i class="bi bi-dot"></i>
                                            {{ $detail->produk->nama ?? 'Produk dihapus' }}
                                            <span class="text-secondary">({{ $detail->jumlah }}x)</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="fw-bold text-warning-emphasis">
                                Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill text-bg-success px-3 py-2">
                                    <i class="bi bi-check-circle-fill me-1"></i> {{ $item->status }}
                                </span>
                            </td>
                            <td class="text-secondary small">
                                {{ $item->created_at?->format('d M Y, H:i') }} WIB
                            </td>
                            <td class="text-end pe-3">
                                <a href="{{ route('admin.penjualan.show', $item) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i> Detail Nota
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-5">
                                <i class="bi bi-receipt fs-2 d-block mb-2"></i>
                                Belum ada data transaksi penjualan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($penjualan->hasPages())
            <div class="card-footer bg-transparent py-3">
                {{ $penjualan->links() }}
            </div>
        @endif
    </div>
@endsection

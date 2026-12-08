@extends('layout.user')

@section('title', 'Riwayat Pesanan Saya')

@section('content')
    @php
        $checkoutWa = session('checkout_wa');
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Riwayat Pesanan Saya</h1>
            <p class="text-secondary small mb-0">Daftar pesanan Dapur Razka yang telah berhasil kamu checkout</p>
        </div>
        <a href="{{ route('user.katalog') }}" class="btn btn-sun btn-sm px-3">
            <i class="bi bi-bag-plus me-1"></i> Pesan Lagi
        </a>
    </div>

    <!-- Banner Konfirmasi Checkout + Tombol WhatsApp -->
    @if ($checkoutWa)
        <div class="card p-4 mb-4 border-success" style="background-color: var(--sage-soft);">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge text-bg-success rounded-pill mb-2">
                        <i class="bi bi-check-circle-fill me-1"></i> Checkout Berhasil
                    </span>
                    <h2 class="h4 fw-bold mb-1">Pesanan {{ $checkoutWa['kode_transaksi'] }} Siap Dikonfirmasi!</h2>
                    <p class="text-secondary small mb-0">
                        Total Pembayaran: <strong class="price-text">Rp {{ number_format($checkoutWa['total_harga'], 0, ',', '.') }}</strong>.
                        Klik tombol hijau di bawah untuk mengirim rincian pesanan langsung ke WhatsApp Admin Dapur Razka.
                    </p>
                </div>
                <a href="{{ $checkoutWa['wa_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-wa btn-lg px-4 shadow-sm">
                    <i class="bi bi-whatsapp fs-5"></i> Kirim Rincian Pesanan ke WhatsApp Admin
                </a>
            </div>
        </div>

        <!-- Modal Konfirmasi Checkout Otomatis -->
        <div class="modal fade" id="checkoutWaModal" tabindex="-1" aria-labelledby="checkoutWaModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold" id="checkoutWaModalLabel">
                            <i class="bi bi-check-circle-fill text-success me-1"></i> Pesanan Berhasil Dibuat
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="p-3 rounded-3 mb-3" style="background-color: var(--sage-soft);">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-secondary">Kode Transaksi</span>
                                <strong>{{ $checkoutWa['kode_transaksi'] }}</strong>
                            </div>
                            <div class="d-flex justify-content-between small">
                                <span class="text-secondary">Nama Pembeli</span>
                                <strong>{{ $checkoutWa['nama_pembeli'] }}</strong>
                            </div>
                        </div>

                        <ul class="list-group list-group-flush mb-3">
                            @foreach ($checkoutWa['items'] as $item)
                                <li class="list-group-item d-flex justify-content-between px-0 bg-transparent">
                                    <span>{{ $item['nama'] }} <small class="text-secondary">x{{ $item['qty'] }}</small></span>
                                    <span class="fw-semibold">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-4">
                            <span class="fw-bold">Total Pembayaran</span>
                            <span class="fs-5 fw-bold price-text">Rp {{ number_format($checkoutWa['total_harga'], 0, ',', '.') }}</span>
                        </div>

                        <a href="{{ $checkoutWa['wa_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-wa btn-lg w-100">
                            <i class="bi bi-whatsapp fs-5"></i> Kirim Rincian Pesanan ke WhatsApp Admin
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @forelse ($pesanan as $trx)
        @php
            $barisWa = [];
            foreach ($trx->details as $idx => $d) {
                $no = $idx + 1;
                $namaMenu = $d->produk->nama ?? 'Menu';
                $barisWa[] = "{$no}. {$namaMenu} x{$d->jumlah} — Rp " . number_format($d->subtotal, 0, ',', '.');
            }
            $teksWa = "Halo Admin Dapur Razka, saya ingin konfirmasi pesanan:\n\n"
                . "*Kode Transaksi:* {$trx->kode_transaksi}\n"
                . "*Nama Pembeli:* " . Auth::user()->name . "\n\n"
                . "*Daftar Menu:*\n"
                . implode("\n", $barisWa) . "\n\n"
                . "*Total Pembayaran:* Rp " . number_format($trx->total_harga, 0, ',', '.') . "\n\n"
                . "Terima kasih!";
            $linkWa = 'https://wa.me/6287708771556?text=' . urlencode($teksWa);
        @endphp

        <div class="card p-4 mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-3 mb-3 gap-2">
                <div>
                    <span class="fw-bold me-2" style="color: var(--primary);">{{ $trx->kode_transaksi }}</span>
                    <span class="text-secondary small">
                        <i class="bi bi-calendar3 me-1"></i>{{ $trx->created_at?->format('d M Y, H:i') }} WIB
                    </span>
                </div>
                <span class="badge rounded-pill text-bg-success px-3 py-2">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ $trx->status }}
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0">
                    <tbody>
                        @foreach ($trx->details as $detail)
                            <tr>
                                <td style="width: 64px;">
                                    @if ($detail->produk)
                                        <img src="{{ $detail->produk->gambar_url }}" alt="{{ $detail->produk->nama }}" class="rounded-3 border object-fit-cover" style="width: 52px; height: 52px;">
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $detail->produk->nama ?? 'Menu' }}</div>
                                    <small class="text-secondary">{{ $detail->jumlah }} porsi x Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</small>
                                </td>
                                <td class="text-end fw-semibold">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center border-top pt-3 mt-2 gap-2">
                <div class="d-flex align-items-center gap-3">
                    <span class="text-secondary small">Total: {{ $trx->details->sum('jumlah') }} porsi</span>
                    <a href="{{ $linkWa }}" target="_blank" rel="noopener noreferrer" class="btn btn-wa btn-sm">
                        <i class="bi bi-whatsapp"></i> Kirim ke WhatsApp Admin
                    </a>
                </div>
                <div>
                    <span class="text-secondary small me-2">Total Bayar:</span>
                    <span class="fs-5 fw-bold price-text">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    @empty
        <div class="card p-5 text-center">
            <i class="bi bi-receipt fs-1 text-secondary mb-3"></i>
            <h2 class="h5 fw-bold">Belum Ada Riwayat Pesanan</h2>
            <p class="text-secondary mb-4">Kamu belum melakukan checkout pesanan. Yuk pilih menu favoritmu di Dapur Razka!</p>
            <div>
                <a href="{{ route('user.katalog') }}" class="btn btn-sun px-4">
                    Pesan Sekarang
                </a>
            </div>
        </div>
    @endforelse
@endsection

@if ($checkoutWa)
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modalEl = document.getElementById('checkoutWaModal');
                if (modalEl && typeof bootstrap !== 'undefined') {
                    const modal = new bootstrap.Modal(modalEl);
                    modal.show();
                }
            });
        </script>
    @endpush
@endif

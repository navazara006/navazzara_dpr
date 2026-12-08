<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    private const WA_ADMIN = '6287708771556';

    public function index()
    {
        $keranjang = session('keranjang', []);
        $items = [];
        $totalHarga = 0;

        if (!empty($keranjang)) {
            $produkList = Produk::with('kategori')->whereIn('id', array_keys($keranjang))->get()->keyBy('id');

            foreach ($keranjang as $produkId => $qty) {
                if (isset($produkList[$produkId])) {
                    $produk = $produkList[$produkId];
                    $subtotal = $produk->harga * $qty;
                    $totalHarga += $subtotal;

                    $items[] = [
                        'produk' => $produk,
                        'qty' => $qty,
                        'subtotal' => $subtotal,
                    ];
                }
            }
        }

        return view('user.keranjang', compact('items', 'totalHarga'));
    }

    public function tambah(Request $request, Produk $produk)
    {
        if ($produk->stok <= 0) {
            return back()->with('error', 'Maaf, porsi menu "' . $produk->nama . '" sedang habis.');
        }

        $qtyInput = max(1, (int) $request->input('qty', 1));
        $keranjang = session('keranjang', []);
        $qtySaatIni = $keranjang[$produk->id] ?? 0;

        if ($qtySaatIni + $qtyInput > $produk->stok) {
            return back()->with('error', 'Jumlah pesanan melebihi porsi tersedia "' . $produk->nama . '" (' . $produk->stok . ' porsi).');
        }

        $keranjang[$produk->id] = $qtySaatIni + $qtyInput;
        session(['keranjang' => $keranjang]);

        return back()->with('success', 'Menu "' . $produk->nama . '" berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, Produk $produk)
    {
        $qty = (int) $request->input('qty', 1);
        $keranjang = session('keranjang', []);

        if ($qty <= 0) {
            unset($keranjang[$produk->id]);
            session(['keranjang' => $keranjang]);

            return redirect()->route('user.keranjang')->with('success', 'Menu dihapus dari keranjang.');
        }

        if ($qty > $produk->stok) {
            return redirect()->route('user.keranjang')
                ->with('error', 'Jumlah melebihi porsi tersedia "' . $produk->nama . '" (' . $produk->stok . ' porsi).');
        }

        $keranjang[$produk->id] = $qty;
        session(['keranjang' => $keranjang]);

        return redirect()->route('user.keranjang')->with('success', 'Jumlah pesanan berhasil diperbarui.');
    }

    public function hapus(Produk $produk)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$produk->id]);
        session(['keranjang' => $keranjang]);

        return redirect()->route('user.keranjang')->with('success', 'Menu "' . $produk->nama . '" dihapus dari keranjang.');
    }

    public function checkout()
    {
        $keranjang = session('keranjang', []);

        if (empty($keranjang)) {
            return redirect()->route('user.keranjang')->with('error', 'Keranjang pesanan Anda masih kosong.');
        }

        $produkList = Produk::whereIn('id', array_keys($keranjang))->get()->keyBy('id');
        $totalHarga = 0;

        foreach ($keranjang as $produkId => $qty) {
            if (!isset($produkList[$produkId])) {
                return redirect()->route('user.keranjang')->with('error', 'Salah satu menu tidak ditemukan.');
            }

            $produk = $produkList[$produkId];
            if ($produk->stok < $qty) {
                return redirect()->route('user.keranjang')
                    ->with('error', 'Porsi menu "' . $produk->nama . '" tidak mencukupi (tersedia ' . $produk->stok . ' porsi).');
            }

            $totalHarga += $produk->harga * $qty;
        }

        // Buat kode transaksi unik dan simpan transaksi secara atomik
        $urutan = (Penjualan::max('id') ?? 0) + 1;
        $kodeTransaksi = 'TRX-' . now()->format('Ymd') . '-' . str_pad((string) $urutan, 3, '0', STR_PAD_LEFT);

        $rincianItems = [];

        DB::transaction(function () use ($kodeTransaksi, $totalHarga, $keranjang, $produkList, &$rincianItems) {
            $penjualan = Penjualan::create([
                'kode_transaksi' => $kodeTransaksi,
                'user_id' => Auth::id(),
                'total_harga' => $totalHarga,
                'status' => 'Selesai',
            ]);

            foreach ($keranjang as $produkId => $qty) {
                $produk = $produkList[$produkId];
                $subtotal = $produk->harga * $qty;

                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'produk_id' => $produk->id,
                    'jumlah' => $qty,
                    'harga_satuan' => $produk->harga,
                    'subtotal' => $subtotal,
                ]);

                $produk->decrement('stok', $qty);

                $rincianItems[] = [
                    'nama' => $produk->nama,
                    'qty' => $qty,
                    'subtotal' => $subtotal,
                ];
            }
        });

        // Susun pesan WhatsApp otomatis
        $namaPembeli = Auth::user()->name;
        $barisMenu = [];
        foreach ($rincianItems as $index => $item) {
            $nomor = $index + 1;
            $barisMenu[] = "{$nomor}. {$item['nama']} x{$item['qty']} — Rp " . number_format($item['subtotal'], 0, ',', '.');
        }

        $pesanWa = "Halo Admin Dapur Razka, saya ingin konfirmasi pesanan:\n\n"
            . "*Kode Transaksi:* {$kodeTransaksi}\n"
            . "*Nama Pembeli:* {$namaPembeli}\n\n"
            . "*Daftar Menu:*\n"
            . implode("\n", $barisMenu) . "\n\n"
            . "*Total Pembayaran:* Rp " . number_format($totalHarga, 0, ',', '.') . "\n\n"
            . "Terima kasih!";

        $waUrl = 'https://wa.me/' . self::WA_ADMIN . '?text=' . urlencode($pesanWa);

        session()->forget('keranjang');

        return redirect()->route('user.pesanan')
            ->with('success', 'Pesanan berhasil disimpan dengan kode ' . $kodeTransaksi . '! Silakan kirim rincian pesanan ke WhatsApp Admin.')
            ->with('checkout_wa', [
                'kode_transaksi' => $kodeTransaksi,
                'nama_pembeli' => $namaPembeli,
                'items' => $rincianItems,
                'total_harga' => $totalHarga,
                'wa_url' => $waUrl,
            ]);
    }

    public function pesanan()
    {
        $pesanan = Penjualan::with(['details.produk.kategori'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.pesanan', compact('pesanan'));
    }

    public function favorit()
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            abort(403, 'Fitur favorit hanya tersedia untuk pembeli dan tamu.');
        }

        $favoritIds = session('favorit', []);
        $produkFavorit = collect();

        if (!empty($favoritIds)) {
            $produkFavorit = Produk::with('kategori')->whereIn('id', $favoritIds)->get();
        }

        return view('user.favorit', compact('produkFavorit'));
    }

    public function toggleFavorit(Produk $produk)
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            abort(403, 'Fitur favorit hanya tersedia untuk pembeli dan tamu.');
        }

        $favorit = session('favorit', []);

        if (in_array($produk->id, $favorit)) {
            $favorit = array_values(array_diff($favorit, [$produk->id]));
            $pesan = 'Menu "' . $produk->nama . '" dihapus dari daftar favorit.';
        } else {
            $favorit[] = $produk->id;
            $pesan = 'Menu "' . $produk->nama . '" disimpan ke daftar favorit.';
        }

        session(['favorit' => $favorit]);

        return back()->with('success', $pesan);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use App\Models\Penjualan;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();
        $produkTersedia = Produk::where('stok', '>', 0)->count();
        $produkHabis = Produk::where('stok', 0)->count();
        $totalKategori = KategoriProduk::count();
        $totalPenjualan = Penjualan::count();
        $totalPendapatan = Penjualan::sum('total_harga');

        $stokMenipis = Produk::with('kategori')
            ->where('stok', '<=', 5)
            ->orderBy('stok')
            ->limit(5)
            ->get();

        $produkTerbaru = Produk::with('kategori')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'produkTersedia',
            'produkHabis',
            'totalKategori',
            'totalPenjualan',
            'totalPendapatan',
            'stokMenipis',
            'produkTerbaru'
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\KategoriProduk;
use App\Models\Produk;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function beranda()
    {
        $kategori = KategoriProduk::withCount('produk')->orderBy('id')->get();

        $produkTerbaru = Produk::with('kategori')
            ->withAvg('ulasan', 'rating')
            ->withCount('ulasan')
            ->latest()
            ->take(8)
            ->get();

        // Menu unggulan kategori Menu Ayam untuk badge "Menu Ayam Paling Sering Dipesan"
        $produkUnggulan = Produk::with('kategori')
            ->withAvg('ulasan', 'rating')
            ->withCount('ulasan')
            ->whereHas('kategori', function ($query) {
                $query->where('nama_kategori', 'Menu Ayam');
            })
            ->where('stok', '>', 0)
            ->first()
            ?? Produk::with('kategori')->withAvg('ulasan', 'rating')->withCount('ulasan')->where('stok', '>', 0)->first();

        return view('user.beranda', compact('kategori', 'produkTerbaru', 'produkUnggulan'));
    }

    public function katalog(Request $request)
    {
        $kategori = KategoriProduk::withCount('produk')->orderBy('id')->get();

        $produk = Produk::with('kategori')
            ->withAvg('ulasan', 'rating')
            ->withCount('ulasan')
            ->when($request->q, function ($query, $q) {
                $query->where('nama', 'like', '%' . $q . '%');
            })
            ->when($request->kategori, function ($query, $kategoriId) {
                $query->where('kategori_produk_id', $kategoriId);
            })
            ->when($request->urut, function ($query, $urut) {
                if ($urut === 'termurah') {
                    $query->orderBy('harga', 'asc');
                } elseif ($urut === 'termahal') {
                    $query->orderBy('harga', 'desc');
                } else {
                    $query->latest();
                }
            }, function ($query) {
                $query->latest();
            })
            ->paginate(8)
            ->withQueryString();

        return view('user.katalog', compact('produk', 'kategori'));
    }

    public function show(Produk $produk)
    {
        $produk->load([
            'kategori',
            'ulasan' => function ($query) {
                $query->with('user')->latest();
            },
        ]);

        $rataRating = $produk->ulasan->avg('rating');
        $jumlahUlasan = $produk->ulasan->count();

        $produkSerupa = Produk::with('kategori')
            ->withAvg('ulasan', 'rating')
            ->withCount('ulasan')
            ->where('kategori_produk_id', $produk->kategori_produk_id)
            ->where('id', '!=', $produk->id)
            ->take(4)
            ->get();

        return view('user.produk.show', compact('produk', 'produkSerupa', 'rataRating', 'jumlahUlasan'));
    }
}

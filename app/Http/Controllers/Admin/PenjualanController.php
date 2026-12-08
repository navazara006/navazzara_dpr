<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $penjualan = Penjualan::with(['user', 'details.produk'])
            ->when($request->q, function ($query, $q) {
                $query->where('kode_transaksi', 'like', '%' . $q . '%')
                    ->orWhereHas('user', function ($uq) use ($q) {
                        $uq->where('name', 'like', '%' . $q . '%');
                    });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalPendapatan = Penjualan::sum('total_harga');
        $totalTransaksi = Penjualan::count();

        return view('admin.penjualan.index', compact('penjualan', 'totalPendapatan', 'totalTransaksi'));
    }

    public function show(Penjualan $penjualan)
    {
        $penjualan->load(['user', 'details.produk.kategori']);

        return view('admin.penjualan.show', compact('penjualan'));
    }
}

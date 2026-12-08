<?php

namespace Database\Seeders;

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;

class PenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pembeli = User::where('role', 'user')->first();
        $menu1 = Produk::where('nama', 'Paket Nasi Ikan Nila Goreng')->first() ?? Produk::first();
        $menu2 = Produk::where('nama', 'Nasi Goreng Cikur')->first() ?? Produk::skip(1)->first();

        if ($pembeli && $menu1 && $menu2) {
            $subtotal1 = $menu1->harga * 2;
            $subtotal2 = $menu2->harga * 1;
            $total = $subtotal1 + $subtotal2;

            $penjualan = Penjualan::create([
                'kode_transaksi' => 'TRX-' . now()->format('Ymd') . '-001',
                'user_id' => $pembeli->id,
                'total_harga' => $total,
                'status' => 'Selesai',
            ]);

            DetailPenjualan::create([
                'penjualan_id' => $penjualan->id,
                'produk_id' => $menu1->id,
                'jumlah' => 2,
                'harga_satuan' => $menu1->harga,
                'subtotal' => $subtotal1,
            ]);

            DetailPenjualan::create([
                'penjualan_id' => $penjualan->id,
                'produk_id' => $menu2->id,
                'jumlah' => 1,
                'harga_satuan' => $menu2->harga,
                'subtotal' => $subtotal2,
            ]);
        }
    }
}

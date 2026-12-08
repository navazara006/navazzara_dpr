<?php

namespace Database\Seeders;

use App\Models\KategoriProduk;
use Illuminate\Database\Seeder;

class KategoriProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategori = [
            'Menu Ikan',
            'Menu Ayam',
            'Menu Nasi Goreng',
        ];

        foreach ($kategori as $nama) {
            KategoriProduk::create([
                'nama_kategori' => $nama,
            ]);
        }
    }
}

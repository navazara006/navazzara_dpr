<?php

namespace Database\Seeders;

use App\Models\KategoriProduk;
use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ikanId = KategoriProduk::where('nama_kategori', 'Menu Ikan')->value('id');
        $ayamId = KategoriProduk::where('nama_kategori', 'Menu Ayam')->value('id');
        $nasiGorengId = KategoriProduk::where('nama_kategori', 'Menu Nasi Goreng')->value('id');

        $daftarMenu = [
            // ===== KATEGORI MENU IKAN (1 - 4) =====
            [
                'kategori_produk_id' => $ikanId,
                'nama'               => 'Paket Nasi Ikan Nila Goreng',
                'deskripsi'          => 'Sudah termasuk Nasi, Ikan Nila Goreng, Tempe, Tahu, Lalab, dan Sambel.',
                'harga'              => 25000,
                'stok'               => 20,
                'gambar'             => 'images/produk/menu-1.jpg',
            ],
            [
                'kategori_produk_id' => $ikanId,
                'nama'               => 'Paket Nasi Ikan Nila Cobek',
                'deskripsi'          => 'Paket Nasi dengan Ikan Nila bumbu cobek khas Sunda. Catatan: tidak termasuk lalab & sambel.',
                'harga'              => 25000,
                'stok'               => 15,
                'gambar'             => 'images/produk/menu-2.jpg',
            ],
            [
                'kategori_produk_id' => $ikanId,
                'nama'               => 'Paket Nasi Ikan Nila Bakar',
                'deskripsi'          => 'Sudah termasuk Nasi, Ikan Nila Bakar kecap, Tempe, Tahu, Lalab, dan Sambel.',
                'harga'              => 25000,
                'stok'               => 18,
                'gambar'             => 'images/produk/menu-3.jpg',
            ],
            [
                'kategori_produk_id' => $ikanId,
                'nama'               => 'Paket Nasi Ikan Nila Rica',
                'deskripsi'          => 'Sudah termasuk Nasi, Ikan Nila bumbu rica pedas gurih, Tempe, Tahu, Lalab, dan Sambel.',
                'harga'              => 25000,
                'stok'               => 12,
                'gambar'             => 'images/produk/menu-4.jpg',
            ],

            // ===== KATEGORI MENU AYAM (5 - 12) =====
            [
                'kategori_produk_id' => $ayamId,
                'nama'               => 'Paket Nasi Ayam Goreng',
                'deskripsi'          => 'Sudah termasuk Nasi, Ayam Goreng, Tempe, Tahu, Lalab, dan Sambel.',
                'harga'              => 25000,
                'stok'               => 25,
                'gambar'             => 'images/produk/menu-5.jpg',
            ],
            [
                'kategori_produk_id' => $ayamId,
                'nama'               => 'Paket Nasi Ayam Tutug Oncom',
                'deskripsi'          => 'Sudah termasuk Nasi Tutug Oncom khas Sunda, Ayam, Tempe, Tahu, Lalab, dan Sambel.',
                'harga'              => 25000,
                'stok'               => 22,
                'gambar'             => 'images/produk/menu-6.jpg',
            ],
            [
                'kategori_produk_id' => $ayamId,
                'nama'               => 'Paket Nasi Ayam Bakar',
                'deskripsi'          => 'Sudah termasuk Nasi, Ayam Bakar kecap gurih, Tempe, Tahu, Lalab, dan Sambel.',
                'harga'              => 25000,
                'stok'               => 20,
                'gambar'             => 'images/produk/menu-7.jpg',
            ],
            [
                'kategori_produk_id' => $ayamId,
                'nama'               => 'Paket Nasi Ayam Rica',
                'deskripsi'          => 'Sudah termasuk Nasi, Ayam bumbu rica pedas gurih, Tempe, Tahu, Lalab, dan Sambel.',
                'harga'              => 25000,
                'stok'               => 14,
                'gambar'             => 'images/produk/menu-8.jpg',
            ],
            [
                'kategori_produk_id' => $ayamId,
                'nama'               => 'Paket Nasi Ayam Sambel Penyet',
                'deskripsi'          => 'Sudah termasuk Nasi, Ayam dengan sambel penyet, Tempe, Tahu, Lalab, dan Sambel.',
                'harga'              => 25000,
                'stok'               => 16,
                'gambar'             => 'images/produk/menu-9.jpg',
            ],
            [
                'kategori_produk_id' => $ayamId,
                'nama'               => 'Paket Nasi Ayam Sambel Ijo',
                'deskripsi'          => 'Sudah termasuk Nasi, Ayam dengan sambel ijo segar, Tempe, Tahu, Lalab, dan Sambel.',
                'harga'              => 25000,
                'stok'               => 19,
                'gambar'             => 'images/produk/menu-10.jpg',
            ],
            [
                'kategori_produk_id' => $ayamId,
                'nama'               => 'Paket Nasi Ayam Sambel Dadak',
                'deskripsi'          => 'Sudah termasuk Nasi, Ayam dengan sambel dadak khas Sunda, Tempe, Tahu, Lalab, dan Sambel.',
                'harga'              => 25000,
                'stok'               => 15,
                'gambar'             => 'images/produk/menu-11.jpg',
            ],
            [
                'kategori_produk_id' => $ayamId,
                'nama'               => 'Paket Nasi Ayam Sambel Matah',
                'deskripsi'          => 'Sudah termasuk Nasi, Ayam dengan sambel matah segar, Tempe, Tahu, Lalab, dan Sambel.',
                'harga'              => 25000,
                'stok'               => 0, // Stok 0 untuk uji badge Habis
                'gambar'             => 'images/produk/menu-12.jpg',
            ],

            // ===== KATEGORI MENU NASI GORENG (13 - 18) =====
            [
                'kategori_produk_id' => $nasiGorengId,
                'nama'               => 'Nasi Goreng Biasa',
                'deskripsi'          => 'Nasi goreng rumahan gurih dengan bumbu tradisional, telur, dan kerupuk.',
                'harga'              => 15000,
                'stok'               => 30,
                'gambar'             => 'images/produk/menu-13.jpg',
            ],
            [
                'kategori_produk_id' => $nasiGorengId,
                'nama'               => 'Nasi Goreng Ayam',
                'deskripsi'          => 'Nasi goreng rumahan dengan suwiran daging ayam gurih, telur, dan kerupuk.',
                'harga'              => 20000,
                'stok'               => 24,
                'gambar'             => 'images/produk/menu-14.jpg',
            ],
            [
                'kategori_produk_id' => $nasiGorengId,
                'nama'               => 'Nasi Goreng Sosis',
                'deskripsi'          => 'Nasi goreng rumahan dengan irisan sosis nikmat, telur, dan kerupuk.',
                'harga'              => 20000,
                'stok'               => 20,
                'gambar'             => 'images/produk/menu-15.jpg',
            ],
            [
                'kategori_produk_id' => $nasiGorengId,
                'nama'               => 'Nasi Goreng Baso',
                'deskripsi'          => 'Nasi goreng rumahan dengan potongan baso sapi kenyal, telur, dan kerupuk.',
                'harga'              => 20000,
                'stok'               => 18,
                'gambar'             => 'images/produk/menu-16.jpg',
            ],
            [
                'kategori_produk_id' => $nasiGorengId,
                'nama'               => 'Nasi Goreng Cikur',
                'deskripsi'          => 'Nasi goreng khas Sunda beraroma kencur (cikur) yang harum dan menggugah selera.',
                'harga'              => 15000,
                'stok'               => 28,
                'gambar'             => 'images/produk/menu-17.jpg',
            ],
            [
                'kategori_produk_id' => $nasiGorengId,
                'nama'               => 'Nasi Goreng Spesial',
                'deskripsi'          => 'Nasi goreng rumahan komplit dengan topping ayam, sosis, baso, dan telur.',
                'harga'              => 25000,
                'stok'               => 10,
                'gambar'             => 'images/produk/menu-18.jpg',
            ],
        ];

        foreach ($daftarMenu as $menu) {
            Produk::create($menu);
        }
    }
}

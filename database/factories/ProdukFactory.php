<?php

namespace Database\Factories;

use App\Models\KategoriProduk;
use App\Models\Produk;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Produk>
 */
class ProdukFactory extends Factory
{
    protected $model = Produk::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $bajuId = KategoriProduk::where('nama_kategori', 'Baju')->value('id') ?? 1;
        $celanaId = KategoriProduk::where('nama_kategori', 'Celana')->value('id') ?? 2;
        $aksesorisId = KategoriProduk::where('nama_kategori', 'Aksesoris')->value('id') ?? 3;

        $katalogSesuaiFoto = [
            // Kategori Baju
            [
                'kategori_produk_id' => $bajuId,
                'nama' => 'Sweater Crewneck Ocean Wave Navy',
                'deskripsi' => 'Sweater crewneck fleece lembut warna navy dengan bordir ombak dan matahari khas Adit\'s Store.',
                'gambar' => 'images/produk/produk-4.jpg',
            ],
            [
                'kategori_produk_id' => $bajuId,
                'nama' => 'Jaket Coach Sky Blue Sunbeam',
                'deskripsi' => 'Jaket coach tahan angin warna biru langit cerah dengan kancing snap dan grafis lengan.',
                'gambar' => 'images/produk/produk-5.jpg',
            ],
            [
                'kategori_produk_id' => $bajuId,
                'nama' => 'Jaket Hoodie Windbreaker All-Weather',
                'deskripsi' => 'Jaket hoodie outdoor warna dark navy dengan aksen ritsleting kuning cerah yang tahan cipratan air.',
                'gambar' => 'images/produk/produk-6.jpg',
            ],
            [
                'kategori_produk_id' => $bajuId,
                'nama' => 'Kemeja Linen Pendek Sunshine Yellow',
                'deskripsi' => 'Kemeja lengan pendek berbahan linen adem warna kuning pastel dengan bordir logo di saku dada.',
                'gambar' => 'images/produk/produk-7.jpg',
            ],
            [
                'kategori_produk_id' => $bajuId,
                'nama' => 'Kemeja Flanel Kotak Navy Sun',
                'deskripsi' => 'Kemeja flanel lengan panjang motif kotak-kotak navy, krem, dan garis kuning yang hangat dan rapi.',
                'gambar' => 'images/produk/produk-8.jpg',
            ],
            [
                'kategori_produk_id' => $bajuId,
                'nama' => 'Kaos Graphic Sun & Wave Yellow',
                'deskripsi' => 'Kaos katun combed 24s warna kuning matahari dengan sablon plastisol bertema ombak dan matahari.',
                'gambar' => 'images/produk/produk-1.jpg',
            ],

            // Kategori Celana
            [
                'kategori_produk_id' => $celanaId,
                'nama' => 'Celana Pendek Daily Wear Charcoal',
                'deskripsi' => 'Celana pendek santai bahan katun twill stretch dengan tali serut dan sablon Daily Wear.',
                'gambar' => 'images/produk/produk-2.jpg',
            ],
            [
                'kategori_produk_id' => $celanaId,
                'nama' => 'Celana Cargo Panjang Cream Utility',
                'deskripsi' => 'Celana cargo panjang warna krem dengan 6 saku fungsional dan potongan regular fit yang nyaman.',
                'gambar' => 'images/produk/produk-9.jpg',
            ],
            [
                'kategori_produk_id' => $celanaId,
                'nama' => 'Celana Chino Cargo Khaki Relaxed',
                'deskripsi' => 'Celana panjang chino cargo berbahan katun tebal warna khaki yang cocok untuk aktivitas luar ruang.',
                'gambar' => 'images/produk/produk-9.jpg',
            ],

            // Kategori Aksesoris
            [
                'kategori_produk_id' => $aksesorisId,
                'nama' => 'Sepatu Sneakers Canvas Cream Sun',
                'deskripsi' => 'Sneakers kanvas low-top warna krem dengan aksen stripe kuning-biru dan sol karet vulkanisir anti selip.',
                'gambar' => 'images/produk/produk-10.jpg',
            ],
            [
                'kategori_produk_id' => $aksesorisId,
                'nama' => 'Kacamata Hitam Retro Tortoise Amber',
                'deskripsi' => 'Kacamata gaya frame tortoise klasik dengan lensa amber UV400 lengkap dengan pouch mikrofiber biru.',
                'gambar' => 'images/produk/produk-11.jpg',
            ],
            [
                'kategori_produk_id' => $aksesorisId,
                'nama' => 'Jam Tangan Analog Nylon Strap Navy',
                'deskripsi' => 'Jam tangan kasual minimalis tahan air dengan strap nilon anyam warna navy bergaris kuning.',
                'gambar' => 'images/produk/produk-12.jpg',
            ],
        ];

        $pilihan = fake()->unique()->randomElement($katalogSesuaiFoto);

        return [
            'kategori_produk_id' => $pilihan['kategori_produk_id'],
            'nama' => $pilihan['nama'],
            'deskripsi' => $pilihan['deskripsi'],
            'harga' => fake()->numberBetween(15, 60) * 5000,
            'stok' => fake()->numberBetween(0, 30),
            'gambar' => $pilihan['gambar'],
        ];
    }
}

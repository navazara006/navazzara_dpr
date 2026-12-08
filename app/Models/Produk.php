<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $fillable = [
        'kategori_produk_id',
        'nama',
        'deskripsi',
        'harga',
        'stok',
        'gambar',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_produk_id');
    }

    public function ulasan(): HasMany
    {
        return $this->hasMany(Ulasan::class, 'produk_id');
    }

    public function getGambarUrlAttribute(): string
    {
        if (empty($this->gambar)) {
            return asset('images/produk/menu-1.jpg');
        }

        if (str_starts_with($this->gambar, 'images/')) {
            if (file_exists(public_path($this->gambar))) {
                return asset($this->gambar);
            }

            return asset('images/produk/menu-13.jpg');
        }

        return asset('storage/' . $this->gambar);
    }
}

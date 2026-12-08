<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    public function store(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['required', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Silakan pilih rating bintang terlebih dahulu.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'komentar.required' => 'Komentar ulasan wajib diisi.',
        ]);

        Ulasan::create([
            'produk_id' => $produk->id,
            'user_id' => Auth::id(),
            'rating' => $validated['rating'],
            'komentar' => $validated['komentar'],
        ]);

        return redirect()->route('user.produk.show', $produk)
            ->with('success', 'Terima kasih! Ulasan Anda berhasil ditambahkan.');
    }
}

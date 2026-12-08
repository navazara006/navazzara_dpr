<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = KategoriProduk::withCount('produk')
            ->orderBy('nama_kategori')
            ->get();

        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        $kategori = new KategoriProduk();

        return view('admin.kategori.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        KategoriProduk::create($data);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori produk baru berhasil ditambahkan.');
    }

    public function edit(KategoriProduk $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, KategoriProduk $kategori)
    {
        $data = $this->validasi($request, $kategori->id);

        $kategori->update($data);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori produk berhasil diperbarui.');
    }

    public function destroy(KategoriProduk $kategori)
    {
        $kategori->delete();

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori produk beserta produk di dalamnya berhasil dihapus.');
    }

    private function validasi(Request $request, ?int $ignoreId = null): array
    {
        $uniqueRule = 'unique:kategori_produk,nama_kategori';
        if ($ignoreId) {
            $uniqueRule .= ',' . $ignoreId;
        }

        return $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', $uniqueRule],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique' => 'Nama kategori sudah terdaftar, gunakan nama lain.',
        ]);
    }
}

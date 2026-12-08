<div class="row g-3">
    <div class="col-12 col-md-8">
        <div class="mb-3">
            <label for="nama" class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
            <input
                type="text"
                name="nama"
                id="nama"
                class="form-control @error('nama') is-invalid @enderror"
                value="{{ old('nama', $produk->nama) }}"
                placeholder="Contoh: Kaos Oversize Sunbeam"
                required
            >
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-12 col-sm-4">
                <label for="kategori_produk_id" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                <select
                    name="kategori_produk_id"
                    id="kategori_produk_id"
                    class="form-select @error('kategori_produk_id') is-invalid @enderror"
                    required
                >
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategori as $kat)
                        <option
                            value="{{ $kat->id }}"
                            {{ old('kategori_produk_id', $produk->kategori_produk_id) == $kat->id ? 'selected' : '' }}
                        >
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_produk_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-sm-4">
                <label for="harga" class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                <input
                    type="number"
                    name="harga"
                    id="harga"
                    min="0"
                    class="form-control @error('harga') is-invalid @enderror"
                    value="{{ old('harga', $produk->harga) }}"
                    placeholder="Contoh: 125000"
                    required
                >
                @error('harga')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-sm-4">
                <label for="stok" class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                <input
                    type="number"
                    name="stok"
                    id="stok"
                    min="0"
                    class="form-control @error('stok') is-invalid @enderror"
                    value="{{ old('stok', $produk->stok ?? 0) }}"
                    required
                >
                @error('stok')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label fw-semibold">Deskripsi Produk <span class="text-danger">*</span></label>
            <textarea
                name="deskripsi"
                id="deskripsi"
                rows="4"
                class="form-control @error('deskripsi') is-invalid @enderror"
                placeholder="Tuliskan spesifikasi bahan, ukuran, dan keunggulan produk..."
                required
            >{{ old('deskripsi', $produk->deskripsi) }}</textarea>
            @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="mb-3">
            <label for="gambar" class="form-label fw-semibold">Foto Produk (Opsional)</label>
            <input
                type="file"
                name="gambar"
                id="gambar"
                accept=".jpg,.jpeg,.png"
                class="form-control @error('gambar') is-invalid @enderror"
            >
            <div class="form-text">Format JPG, JPEG, atau PNG (Maks. 2MB).</div>
            @error('gambar')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="border rounded-3 p-3 text-center">
            <div class="small text-secondary mb-2">Preview Gambar Saat Ini</div>
            <img
                src="{{ $produk->gambar_url }}"
                alt="Preview Gambar"
                id="imgPreview"
                class="img-fluid rounded-3 object-fit-cover border"
                style="max-height: 200px;"
            >
        </div>
    </div>
</div>

<hr class="my-4">

<div class="d-flex justify-content-end gap-2">
    <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Batal
    </a>
    <button type="submit" class="btn btn-sun px-4">
        <i class="bi bi-check-lg me-1"></i> {{ $tombolSimpan ?? 'Simpan Produk' }}
    </button>
</div>

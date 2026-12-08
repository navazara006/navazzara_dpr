<div class="mb-3">
    <label for="nama_kategori" class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
    <input
        type="text"
        name="nama_kategori"
        id="nama_kategori"
        class="form-control @error('nama_kategori') is-invalid @enderror"
        value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
        placeholder="Contoh: Baju, Celana, Aksesoris, Jaket..."
        required
    >
    @error('nama_kategori')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<hr class="my-4">

<div class="d-flex justify-content-end gap-2">
    <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Batal
    </a>
    <button type="submit" class="btn btn-sun px-4">
        <i class="bi bi-check-lg me-1"></i> {{ $tombolSimpan ?? 'Simpan Kategori' }}
    </button>
</div>

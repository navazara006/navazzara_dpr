# Adit's Store — Brighten Your Everyday Style ☀️🌊

Proyek aplikasi web E-Commerce Fashion Kasual berbasis **Laravel 12** untuk mata kuliah **Pemrograman Internet**.

---

## 🔑 Akun Latihan (Pertemuan 13 — Authentication & Role-Based Access Control)

Gunakan akun di bawah ini setelah menjalankan `php artisan migrate:fresh --seed`:

| Role | Nama Akun | Email | Password | Hak Akses |
| :--- | :--- | :--- | :--- | :--- |
| **Admin (Penjual)** | Admin Adit's Store | `admin@aditsstore.test` | `password` | Dashboard Admin, CRUD Produk, CRUD Kategori, Data Pengguna, Profil |
| **User (Pembeli)** | Budi Pembeli | `user@aditsstore.test` | `password` | Beranda, Katalog, Style Guru AI, Favorit, **Keranjang Saya & Checkout**, Profil |

---

## ✨ Fitur Utama

1. **Autentikasi & Otorisasi (Laravel Breeze + RoleMiddleware)**:
   - Register, Login (dengan *Remember Me* & *Rate Limiter*), Logout, Reset Password, dan Edit Profil.
   - Kolom `role` (`admin` / `user`) pada tabel `users` dengan default `user`.
   - Proteksi grup route `/admin/*` menggunakan `->middleware(['auth', 'role:admin'])`.
   - Proteksi halaman khusus pembeli `/keranjang/*` menggunakan `->middleware(['auth', 'role:user'])` (Admin yang membuka `/keranjang` akan mendapat halaman **403 Akses Ditolak**).
   - Pengarah otomatis `/dashboard` sesuai role pengguna yang login.

2. **POV Penjual / Admin (`/admin/dashboard`)**:
   - Statistik KPI inventaris (Total Produk, Produk Tersedia, Produk Habis, Total Kategori) & pantauan stok menipis.
   - CRUD Produk lengkap dengan upload/hapus gambar, pencarian, filter kategori, dan pagination Bootstrap 5.
   - CRUD Kategori lengkap dengan penghitung jumlah produk (`withCount('produk')`).
   - Halaman **Data Pengguna** (`/admin/users`) menampilkan daftar akun, email, badge role, dan tanggal daftar.

3. **POV Pembeli / User (`/`)**:
   - Beranda interaktif, Katalog Produk dengan pencarian, filter kategori, dan pengurutan harga.
   - **Adit's Style Guru AI ✨** (`/style-guru`): Rekomendasi paket *1 Baju + 1 Celana + 1 Aksesoris* otomatis dari stok nyata database.
   - Produk Favorit & **Keranjang Saya** (khusus role `user`) lengkap dengan simulasi Checkout yang mengurangi stok database secara nyata.
   - Dukungan penuh **Light Mode & Dark Mode**.

---

## 🚀 Cara Menjalankan Proyek

```bash
composer install
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

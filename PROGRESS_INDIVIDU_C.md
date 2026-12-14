# Laporan Progress Pengerjaan — Individu C (Modul Tiket & Kategori)

**Studi Kasus 08:** Sistem Pengelolaan Event & Workshop  
**Role / Modul:** Individu C — Modul Tiket & Kategori  
**Cakupan Fitur:** Pengelolaan tipe tiket (`Early Bird`, `VIP`, `Regular`), harga tiket, kuota, fasilitas benefit, autentikasi berbasis role, database relasional, dan RESTful API.

---

## 1. Penyesuaian Lingkungan (Environment)
- **Masalah Awal:** Terminal menjalankan **PHP 8.6.0** yang memicu error `Deprecated: spl_object_hash()` dan `ErrorException` pada `Illuminate\Session\DatabaseSessionHandler` (`create_sid()`), karena dependency Laravel 12 belum mendukung PHP 8.6.
- **Solusi:** Mengembalikan PHP aktif ke **PHP 8.2.12** (`C:\xampp\php`) dan menjalankan `composer update` agar seluruh package di `vendor/` sinkron dengan PHP 8.2.12.

---

## 2. Arsitektur Database Relasional
Dibuat tabel master kategori tiket dan relasi ke tabel pemesanan:
1. **`kategori_tikets`** ([2026_12_08_000001_create_kategori_tikets_table.php](database/migrations/2026_12_08_000001_create_kategori_tikets_table.php))
   - Kolom: `id`, `nama_kategori`, `harga`, `kuota`, `benefit`, `timestamps`.
2. **Relasi `pemesanans` → `kategori_tikets`** ([2026_12_08_000002_add_kategori_tiket_id_to_pemesanans_table.php](database/migrations/2026_12_08_000002_add_kategori_tiket_id_to_pemesanans_table.php))
   - Menambah foreign key `kategori_tiket_id` (`nullable`, `nullOnDelete`).
3. **Relasi `pemesanans` → `users`** ([2026_12_08_000003_add_user_id_to_pemesanans_table.php](database/migrations/2026_12_08_000003_add_user_id_to_pemesanans_table.php))
   - Menambah foreign key `user_id` (`nullable`, `nullOnDelete`) untuk mencatat pembeli setiap pesanan.
4. **Model & Relasi Eloquent:**
   - `KategoriTiket` (`hasMany` ke `Pemesanan`) — [app/Models/KategoriTiket.php](app/Models/KategoriTiket.php)
   - `Pemesanan` (`belongsTo` ke `User` dan `KategoriTiket`) — [app/Models/Pemesanan.php](app/Models/Pemesanan.php)
   - `User` (`hasMany` ke `Pemesanan` + helper `isAdmin()`) — [app/Models/User.php](app/Models/User.php)
5. **Seeder Data Awal:**
   - [KategoriTiketSeeder.php](database/seeders/KategoriTiketSeeder.php) mengisi 3 kategori awal:
     - **Early Bird** — Rp 50.000 (Kuota: 30) — *Akses Seminar, E-Sertifikat, Recording Materi*
     - **Regular** — Rp 100.000 (Kuota: 50) — *Akses Seminar, E-Sertifikat, Recording Materi*
     - **VIP** — Rp 250.000 (Kuota: 20) — *Kursi Baris Depan, Q&A Eksklusif, Lunch*

---

## 3. CRUD Kategori Tiket (Khusus Admin)
- **Controller:** [KategoriTiketController.php](app/Http/Controllers/KategoriTiketController.php) (`index`, `store`, `update`, `destroy`) dengan validasi input `nama_kategori`, `harga`, `kuota`, dan `benefit`.
- **View:** [kategori.blade.php](resources/views/kategori.blade.php) berisi form tambah/edit kategori serta tabel daftar kategori tiket.
- **Route:** `/kategori` dilindungi middleware `['auth', 'role:admin']` pada [routes/web.php](routes/web.php).

---

## 4. Pemisahan Jalur User (Pelanggan) & Admin
Pembagian akses pada [routes/web.php](routes/web.php), [PemesananController.php](app/Http/Controllers/PemesananController.php), dan [tiket.blade.php](resources/views/tiket.blade.php):

- **Jalur User (`role:user`):**
  - Melihat daftar kategori tiket dinamis dari database (harga, sisa kuota, dan benefit).
  - Membeli tiket (`store`): sistem memvalidasi apakah `kuota >= jumlah_tiket`, lalu otomatis mengurangi kuota (`decrement`).
  - Tabel **Daftar Pesanan Saya** hanya menampilkan transaksi milik user yang sedang login (`where('user_id', $user->id)`).
  - Halaman pembayaran hanya bisa diakses oleh pemilik pesanan (`403` jika user lain mencoba mengakses URL `/pembayaran/{id}`).

- **Jalur Admin (`role:admin`):**
  - Tidak diberi form pembelian tiket (dan diblokir di route `POST /tiket` serta `store()`).
  - Memiliki akses penuh mengelola kategori tiket lewat menu **Kelola Kategori Tiket** (`/kategori`).
  - Tabel **Daftar Semua Pemesanan User** menampilkan transaksi dari semua user beserta kolom **Pembeli**, serta tombol **Edit** dan **Hapus**.
  - Saat admin mengedit atau menghapus pesanan, kuota kategori tiket otomatis disesuaikan/dikembalikan.

---

## 5. Alur Pembayaran 2 Tahap
Di [PemesananController.php](app/Http/Controllers/PemesananController.php) dan [pembayaran.blade.php](resources/views/pembayaran.blade.php):
1. **Generate Pembayaran (`POST /pembayaran/{id}`):** User memilih metode `VA` atau `QRIS`. Sistem menyimpan metode dan nomor VA (jika VA), sementara `status_pembayaran` tetap **`Pending`**.
2. **Konfirmasi Pembayaran (`POST /pembayaran/{id}/konfirmasi`):** Setelah nomor VA / QRIS tampil, user menekan tombol **Konfirmasi Pembayaran** agar status berubah menjadi **`Berhasil`**.

---

## 6. Endpoint RESTful API
- Didaftarkan di [bootstrap/app.php](bootstrap/app.php) dan [routes/api.php](routes/api.php).
- Controller [KategoriTiketApiController.php](app/Http/Controllers/Api/KategoriTiketApiController.php) menyediakan endpoint JSON:
  - `GET /api/kategori-tiket` — daftar semua kategori tiket
  - `GET /api/kategori-tiket/{id}` — detail 1 kategori tiket
  - `POST /api/kategori-tiket` — tambah kategori tiket
  - `PUT/PATCH /api/kategori-tiket/{id}` — ubah kategori tiket
  - `DELETE /api/kategori-tiket/{id}` — hapus kategori tiket

---

## 7. Perbaikan UI, Dokumentasi Kode, & Pembersihan File
- **Perbaikan CSS ([public/css/style.css](public/css/style.css)):**
  - Menambahkan `.form-inline` dan `.aksi-group` agar tombol **Edit** dan **Hapus** di dalam tabel tampil sejajar dan tidak saling menutupi (*overlapping*).
  - Menambahkan styling untuk `input[type="text"]` dan melebarkan `.tabel-container` menjadi `780px`.
- **Pembersihan:** Menghapus file duplikat yang tidak terpakai (`resources/css/style.css`).
- **Catatan Kode:** Menambahkan komentar ringkas di setiap file utama (route, model, controller, migration, seeder, dan Blade view) sebagai panduan saat menjelaskan kode.

---

## 8. Poin Singkat untuk Demo / Presentasi ke Dosen
1. **Login sebagai `admin`:**
   - Tunjukkan panel admin tidak bisa membeli tiket, melainkan mengelola master kategori tiket (`/kategori`: tambah/edit tipe tiket, harga, kuota, dan benefit) serta memantau/edit/hapus semua pesanan user.
2. **Login sebagai `user`:**
   - Tunjukkan pilihan tiket otomatis mengambil data dari database lengkap dengan **sisa kuota** dan **benefit**.
   - Pesan tiket → tunjukkan kuota berkurang otomatis dan tabel pesanan hanya menampilkan pesanan milik user tersebut.
   - Lakukan **Generate Pembayaran** (status masih `Pending`) → klik **Konfirmasi Pembayaran** → status berubah menjadi `Berhasil`.
3. **Tunjukkan Database & API:**
   - Tunjukkan relasi tabel `kategori_tikets`, `users`, dan `pemesanans`.
   - Akses `/api/kategori-tiket` untuk menunjukkan output JSON RESTful API.

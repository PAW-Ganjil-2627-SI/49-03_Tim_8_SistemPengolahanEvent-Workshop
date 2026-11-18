# EventSpace - Laravel untuk Pemula

Project ini adalah versi Laravel sederhana dari project PHP EventSpace. Aplikasi bisa menampilkan, menambah, mengedit, dan menghapus data pembicara.

## 1. Yang perlu disiapkan

- PHP 8.2 atau lebih baru
- Composer

Laravel memakai SQLite sebagai database supaya tidak perlu memasang MySQL untuk mulai belajar.

## 2. Menjalankan project

Buka terminal di folder utama project, lalu jalankan:

```bash
php artisan migrate --seed
php artisan serve
```

Setelah itu, buka alamat yang muncul di terminal, biasanya `http://127.0.0.1:8000`.

Perintah `migrate` membuat tabel database. Tambahan `--seed` memasukkan tiga contoh pembicara.

## 3. Menyiapkan akun admin

Setelah migrasi, buat akun admin dengan perintah interaktif berikut:

```bash
php artisan admin:create
```

Masukkan nama, email, dan password admin saat diminta. Password tidak ditampilkan saat diketik dan harus minimal 12 karakter. Alternatifnya, isi `ADMIN_NAME`, `ADMIN_EMAIL`, dan `ADMIN_PASSWORD` di `.env`, lalu jalankan `php artisan db:seed --class=AdminSeeder` (jangan commit nilai password). Buka `/admin/login` untuk masuk. Hanya akun yang memiliki flag admin yang bisa login melalui form tersebut dan mengakses seluruh route CRUD pembicara. Akun biasa dan pengunjung akan ditolak oleh middleware admin.

## 4. Mencoba fitur

- Halaman utama: `/`
- Login admin: `/admin/login`
- Daftar dan CRUD pembicara: `/pembicara` (khusus admin)
- Tambah pembicara: tombol **Tambah Pembicara**
- Edit atau hapus: tombol pada kartu pembicara

Untuk foto, masukkan URL yang diawali `https://` atau nama file yang ada di folder `public/images`, misalnya `images/YEH.jpeg`.

## 5. Mengenal file Laravel

- `routes/web.php`: alamat halaman dan fungsi yang dipanggil.
- `app/Http/Controllers/SpeakerController.php`: proses membaca dan mengubah data pembicara.
- `app/Http/Controllers/AdminAuthController.php`: login dan logout admin.
- `app/Http/Middleware/EnsureUserIsAdmin.php`: memeriksa autentikasi dan hak akses admin.
- `app/Console/Commands/CreateAdminCommand.php`: membuat akun admin secara interaktif.
- `database/seeders/AdminSeeder.php`: membuat akun admin dari nilai di `.env`.
- `app/Models/Speaker.php`: penghubung sederhana antara kode dan tabel `speakers`.
- `database/migrations`: aturan untuk membuat tabel database.
- `database/seeders/SpeakerSeeder.php`: contoh data pembicara.
- `resources/views`: halaman HTML yang memakai Blade.

Contoh alurnya: browser membuka `/pembicara`, route memanggil controller, controller mengambil data melalui model, lalu Blade menampilkan daftar tersebut.

## 6. Menjalankan tes

```bash
php artisan test
```

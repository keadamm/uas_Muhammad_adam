# crud_uas_251011700637 - Warisan Rasa

Ujian Akhir Semester **Rekayasa Web** (Laravel 12) - Program Studi Sistem Informasi, Universitas Pamulang

| | |
|---|---|
| Nama | Muhammad Adam |
| NIM | 251011700637 |
| Kelas | 03SIFM002 |
| Kategori (NIM akhir 7) | **Data Tempat Kuliner** |
| Nama database | `db_uas_251011700637` |

Kolom wajib: **ID Tempat, Gambar, Nama Tempat, Alamat, Jenis Makanan, Jam Operasional**
(kolom pendukung opsional: `deskripsi`).

## Cara menjalankan (Laragon / XAMPP)

Kebutuhan: PHP 8.2+ (disarankan 8.3), Composer, MySQL, ekstensi PHP `gd`, `mbstring`, `pdo_mysql`.

**Cara cepat (Windows):** nyalakan MySQL, lalu klik dua kali `setup.bat`.

**Cara manual:**

```bash
composer install
php artisan migrate:fresh --seed     # database db_uas_251011700637 harus sudah dibuat
php artisan serve
```

Buka http://localhost:8000

Berkas `.env` sudah disertakan (APP_KEY terisi, DB_DATABASE=db_uas_251011700637, user `root` tanpa password).
Sesuaikan `DB_USERNAME` / `DB_PASSWORD` bila MySQL Anda berbeda.

Membuat database lewat terminal Laragon/XAMPP:

```bash
mysql -u root -e "CREATE DATABASE db_uas_251011700637 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

**Alternatif tanpa artisan migrate:** import `database/sql/db_uas_251011700637.sql` lewat phpMyAdmin
(file ini membuat database, tabel, dan data contoh sekaligus). Pilih salah satu: migrate **atau** import SQL.

## Akun login

| Username | Password |
|---|---|
| `admin` | `admin123` |

## Pemenuhan ketentuan soal

| Ketentuan | Implementasi |
|---|---|
| Laravel 12 ke atas | `laravel/framework ^12.0` |
| Frontend publik tanpa login | `/` - `HomeController`, `resources/views/home.blade.php` (Bootstrap 5, filter, pencarian, paginasi, modal detail) |
| Backend hanya setelah login | prefix `/admin` dengan middleware `auth`, tamu diarahkan ke `/login` |
| a) CRUD lengkap | `TempatKulinerController`: `index`, `create`, `show`, `store`, `edit`, `update`, `destroy` |
| b) Bootstrap, responsif | Bootstrap 5.3 + CSS kustom (`public/css/theme.css`, `public/css/admin.css`) |
| c) Kolom wajib sesuai kategori | migration `create_tempat_kuliner_table` |
| d) Validasi input | `$request->validate()` di controller + pesan Bahasa Indonesia, upload gambar maks. 2 MB (JPG/PNG/WEBP) |
| e) Export PDF | `barryvdh/laravel-dompdf`, tombol **Export PDF** / **Unduh PDF** di halaman data |
| f) Form login (tabel users: username & password) | `AuthController`, migration `create_users_table` |
| DataTables | `resources/views/admin/kuliner/index.blade.php` |
| Redirect setelah CRUD | `redirect()->route('admin.kuliner.index')->with('success', ...)` |
| Tanpa Filament/Livewire/Jetstream/Breeze/Nova/Voyager | tidak dipakai; login ditulis manual |

## Struktur penting

```
app/Http/Controllers/   AuthController, DashboardController, HomeController, TempatKulinerController
app/Models/             User, TempatKuliner
database/migrations/    users, tempat_kuliner
database/seeders/       UserSeeder, TempatKulinerSeeder (9 data contoh)
resources/views/        home, auth/login, layouts/admin, admin/dashboard, admin/kuliner/*
routes/web.php          rute publik, login, dan admin
public/uploads/kuliner/ gambar tempat kuliner (disimpan langsung di folder public, tanpa storage:link)
```

## Skenario pengujian

1. Buka `/` tanpa login: daftar tempat kuliner tampil; coba filter jenis dan kolom pencarian.
2. Buka `/admin/dashboard` tanpa login: diarahkan ke `/login`.
3. Login salah: muncul pesan "Username atau password salah."
4. Login `admin` / `admin123`: masuk ke dashboard.
5. **Create**: kirim form kosong, muncul pesan validasi pada tiap kolom wajib; isi lengkap, data tersimpan dan kembali ke daftar.
6. **Read**: tabel DataTables (cari, urut, paginasi) dan tombol detail.
7. **Update**: ubah data, gambar lama tetap bila tidak memilih gambar baru.
8. **Delete**: konfirmasi SweetAlert, data dan file gambar terhapus.
9. **Export PDF**: laporan landscape berisi seluruh data dan gambar.

## Jika composer install bermasalah

Buat project baru `composer create-project laravel/laravel crud_uas_251011700637`, jalankan
`composer require barryvdh/laravel-dompdf`, lalu salin folder `app`, `database`, `resources`, `routes`,
`public/css`, `public/images`, `public/uploads` dan berkas `.env` dari proyek ini.

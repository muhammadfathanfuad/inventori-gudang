# Inventory Gudang

Aplikasi Sistem Informasi Manajemen Inventory Gudang berbasis web (PHP Native) untuk mengelola data barang, stok masuk, stok keluar, serta manajemen karyawan dan penugasan.

## Fitur Utama

- **Autentikasi Pengguna**: Login aman, pemulihan kata sandi (reset password) via Email menggunakan PHPMailer.
- **Dashboard & Analitik**: Menampilkan ringkasan data statistik dan grafik menggunakan Chart.js.
- **Manajemen Barang (Inventory)**:
  - Tambah, Edit, Hapus, dan Lihat data barang (CRUD).
  - Pencatatan Barang Masuk (Stock In).
  - Pencatatan Barang Keluar (Stock Out).
- **Manajemen Pengguna & Karyawan**:
  - Pengelolaan data pengguna (User) dengan berbagai role (Hak Akses).
  - Pengelolaan data karyawan.
- **Manajemen Tugas**: Penugasan (Task Management) untuk karyawan dengan pemantauan status tugas.
- **Otomatisasi Setup Database**: Tersedia skrip `setup.php` untuk inisialisasi database dan tabel secara otomatis.

## Prasyarat (Requirements)

- **Docker** dan **Docker Compose** (Rekomendasi untuk lingkungan lokal)
- ATAU Web Server lokal seperti **XAMPP / Laragon** (PHP >= 7.4)
- MySQL / MariaDB Database

## Cara Instalasi & Penggunaan

Kami telah menyediakan skrip executable `artisan` ala Laravel untuk memudahkan Anda mengatur database dan menjalankan project ini secara otomatis!

### Quick Start (Paling Mudah)

Anda hanya perlu mengeksekusi perintah berikut di terminal pada direktori project:

```bash
php artisan start
```

Anda akan diberikan 2 opsi interaktif:
1. **Docker (Otomatis Penuh)**: Secara otomatis akan mengeksekusi build container (`docker-compose up`), migrate database, memasukkan dummy data (seeding puluhan barang & transaksi), dan langsung membuka web di browser Anda.
2. **Manual (XAMPP/Laragon)**: Pastikan layanan MySQL Anda menyala. Skrip akan otomatis melakukan migrate database, melakukan seeding data dummy, menyalakan built-in PHP server, dan membuka web di browser Anda.

---

### Perintah CLI Khusus (Ala Laravel)

Project ini juga mendukung perintah-perintah CLI satuan jika Anda ingin melakukan kustomisasi:

- `php artisan serve` - Menjalankan server PHP bawaan dan membuka aplikasi di browser (http://localhost:8000)
- `php artisan migrate` - Menjalankan setup pembuatan database & tabel otomatis
- `php artisan db:seed` - Mengisi database dengan puluhan data uji coba (barang, karyawan, dsb)
- `php artisan migrate:fresh --seed` - Melakukan migrasi sekaligus seeding di local (XAMPP)
- `php artisan docker:up` - Menjalankan container Docker (`docker-compose up -d`)
- `php artisan docker:migrate` - Melakukan migrasi database di dalam Docker
- `php artisan docker:seed` - Melakukan seeding database di dalam Docker
- `php artisan docker:fresh --seed` - Melakukan migrasi dan seeding di dalam Docker

## Struktur Direktori Utama

- `assets/` - Menyimpan file CSS, JavaScript, gambar, dan aset statis lainnya.
- `config/` - File konfigurasi aplikasi, termasuk koneksi database (`database.php`).
- `controllers/` - Berisi logika aplikasi dan pengendali alur data (misal: `barangcontrollers.php`, `authcontrollers.php`).
- `models/` - Skrip untuk berinteraksi dengan database (pembuatan tabel, insert data default).
- `views/` - Berisi antarmuka pengguna (UI) yang dibangun menggunakan HTML & PHP.
- `layouts/` - Struktur layout utama seperti sidebar, header, dan footer yang digunakan berulang.

## Teknologi yang Digunakan

- **Backend**: PHP Native (PDO untuk interaksi database)
- **Frontend**: HTML, CSS, JavaScript, Bootstrap / Tailwind (sesuai template)
- **Database**: MySQL
- **Environment**: Docker, Nginx/Apache

## Catatan Tambahan
Jika Anda mengalami kendala saat mengatur ulang kata sandi (reset password), pastikan pengaturan SMTP di dalam controller `authcontrollers.php` atau `MailHelper.php` telah disesuaikan dengan akun Email/SMTP yang aktif.

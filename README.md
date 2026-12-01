# Librava

**Librava** adalah aplikasi web manajemen perpustakaan untuk mengelola katalog buku, anggota, peminjaman, pengembalian, dan laporan dalam satu sistem. Aplikasi ini menyediakan katalog yang dapat ditelusuri pengunjung serta dashboard terpisah untuk admin dan anggota.

## Fitur

- **Katalog buku:** cari buku berdasarkan judul, penulis, atau kategori; filter berdasarkan kategori; lihat ketersediaan stok.
- **Manajemen koleksi:** admin dapat mengelola data buku, kategori, stok, sinopsis, dan sampul buku.
- **Manajemen anggota:** admin dapat mengelola akun dan data anggota perpustakaan.
- **Sirkulasi peminjaman:** admin mencatat peminjaman dan pengembalian; stok buku diperbarui otomatis.
- **Akun anggota:** anggota dapat melihat riwayat peminjaman dan bukti transaksi miliknya.
- **Dashboard dan laporan:** ringkasan aktivitas serta laporan transaksi dengan filter rentang tanggal.
- **Akses berbasis peran:** halaman pengelolaan dibatasi untuk admin, sementara anggota hanya dapat mengakses data dan transaksi miliknya.

## Teknologi

- PHP 8.3+
- Laravel 13
- Blade
- Tailwind CSS 4
- Vite 8
- SQLite (konfigurasi basis data bawaan)

## Menjalankan Secara Lokal

Pastikan PHP, Composer, Node.js, dan npm sudah terpasang.

```bash
git clone https://github.com/MuhammadFahry-GCI/LIBRAVA.git
cd LIBRAVA
composer install
cp .env.example .env
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
npm install
npm run build
php artisan storage:link
php artisan serve
```

Di Windows PowerShell, gunakan `Copy-Item .env.example .env` sebagai pengganti `cp .env.example .env`. Setelah server berjalan, buka `http://127.0.0.1:8000`.

Seeder menyediakan akun demo berikut untuk penggunaan lokal:

| Peran | Username | Password |
| --- | --- | --- |
| Admin | `admin` | `password` |
| Anggota | `anggota` | `password` |

**Akun demo hanya untuk pengembangan lokal. Ganti atau hapus kredensial bawaan sebelum aplikasi digunakan di lingkungan lain.**

## Pengujian

Jalankan pengujian aplikasi dengan:

```bash
php artisan test
```

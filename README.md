# Perpustakaan

Aplikasi katalog koleksi untuk anggota dan pencatatan peminjaman oleh petugas.
Dibuat dengan PHP 8.5, Laravel 13, dan MySQL 8.4.

## Menjalankan

1. Siapkan database (sekali saja, masukkan kata sandi root MySQL):

   ```powershell
   & "C:\Program Files\MySQL\MySQL Server 8.4\bin\mysql.exe" -u root -p -e "source database/setup.sql"
   ```

2. Pasang library, buat tabel, dan isi data contoh:

   ```powershell
   composer setup
   ```

3. Jalankan, lalu buka alamat yang muncul di terminal:

   ```powershell
   php artisan serve
   ```

| Akun demo | Email | Kata sandi |
|---|---|---|
| Petugas | `petugas@perpustakaan.test` | `password` |
| Anggota | `anggota@perpustakaan.test` | `password` |

## Perintah lain

| Perintah | Kegunaan |
|---|---|
| `php artisan test` | Menjalankan semua tes |
| `vendor/bin/pint` | Merapikan gaya kode |
| `php structured/catalog.php` | Program terminal (pemrograman terstruktur) |
| `php artisan migrate:fresh --seed` | Mengulang database dari awal (**semua data terhapus**) |

## Struktur

| Folder | Isi |
|---|---|
| `app/Contracts` | Interface |
| `app/Models` | Class data: `Item` (`Book`, `Magazine`), `Loan`, `User` |
| `app/Services` | Aturan bisnis peminjaman |
| `app/Http` | Controller dan validasi |
| `structured` | Program terstruktur dengan prosedur, fungsi, array, dan file |
| `tests` | Uji unit dan uji fitur |
| `docs` | Dokumen uji kompetensi |

## Dokumen

1. [Spesifikasi dan model](docs/1-spesifikasi-dan-model.md)
2. [Pengujian dan debugging](docs/2-pengujian-dan-debugging.md)
3. [Bukti Unit Kompetensi 1–9](docs/3-bukti-unit-kompetensi.md)

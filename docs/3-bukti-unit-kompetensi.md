# Bukti Unit Kompetensi 1–9

Nomor mengikuti Kriteria Unjuk Kerja (KUK) di formulir APL-02.

## Unit 1 – Menggunakan Spesifikasi Program (J.620100.009.02)

| KUK | Bukti |
|---|---|
| 1.1, 1.2 Metode pengembangan | [Spesifikasi, bagian 2](1-spesifikasi-dan-model.md) |
| 2.1, 2.2 Diagram program, objek, komponen | Spesifikasi, bagian 4–9 |
| 3.1, 3.2 Hasil pemodelan dan IDE | Spesifikasi, bagian 3 dan 10 |

## Unit 2 – Guidelines dan Best Practices (J.620100.016.02)

| KUK | Bukti |
|---|---|
| 1.1 Coding guidelines | PSR-12 / gaya Laravel, diperiksa `vendor/bin/pint --test` |
| 1.2 Struktur sesuai paradigma | OOP di `app/`, terstruktur di `structured/` |
| 1.3 Galat ditangani | `LoanController::store()`, `StoreLoanRequest`, `structured/catalog.php` |
| 2.1 Efisiensi dihitung | [Pengujian, bagian 3](2-pengujian-dan-debugging.md) |
| 2.2 Kemudahan interaksi | Label dan pesan salah di setiap input, bisa dipakai lewat keyboard dan HP |

## Unit 3 – Pemrograman Terstruktur (J.620100.017.02)

Program: `php structured/catalog.php`

| KUK | Bukti |
|---|---|
| 1.1–1.3 Tipe data, sintaks, kontrol | `string`, `int`, `bool`, `array` di `functions.php` |
| 2.1 Baca keyboard, tampil ke layar | `ask()`, `printCatalog()` |
| 2.2 Percabangan dan pengulangan | `if`, `switch`, `do-while`, `while`, `foreach` |
| 3.1 Prosedur | `saveCatalog()`, `printCatalog()` |
| 3.2 Fungsi | `readCatalog()`, `sortCatalog()`, `isValidYear()` |
| 3.3, 3.4 Dipakai bersama dan diberi keterangan | `catalog.php`; komentar di atas setiap fungsi |
| 4.1 Dimensi array | 2 dimensi: baris buku × 3 kolom |
| 4.2 Tipe data array | `title: string, author: string, year: int` |
| 4.3 Panjang array | `count($catalog)` |
| 4.4 Pengurutan array | `usort()` di `sortCatalog()` |
| 5.1, 5.2 Tulis dan baca file | `saveCatalog()`, `readCatalog()` ke `catalog.json` |
| 6.1, 6.2 Bebas salah sintaks | `php -l structured/functions.php` |

## Unit 4 – Pemrograman Berorientasi Objek (J.620100.018.02)

| KUK | Bukti |
|---|---|
| 1.1–1.3 Class, properti, data | `Item`, `Loan`, `LoanService` |
| 1.4 Hak akses | `private` `takeFromShelf()`, `protected` `$fillable`, `public` `borrow()` |
| 2.1–2.3 Tipe data dan kontrol di method | `LoanService::takeFromShelf()` |
| 3.1 Inheritance | `Book` dan `Magazine` turunan `Item` |
| 3.2 Polymorphism | `description()` berbeda di tiap class, dipanggil sama di `catalog.blade.php` |
| 3.3 Overloading | `Loan::dueDateFrom()`: teks atau objek tanggal, hari opsional (cara PHP) |
| 4.1 Interface | `App\Contracts\Borrowable` |
| 4.2 Paket | Namespace `App\Models`, `App\Services`, `App\Contracts` |
| 5.1, 5.2 Bebas salah sintaks | `php -l`, Pint, dan semua tes |

## Unit 5 – Library atau Komponen Pre-existing (J.620100.019.02)

| Komponen | Dipakai untuk | Lisensi | Ukuran (baris) |
|---|---|---|---|
| Illuminate Database | Model, query, migrasi | MIT | 60.984 |
| Illuminate Validation | Validasi form | MIT | 14.261 |
| Illuminate Routing | Rute | MIT | 11.454 |
| Illuminate View | Tampilan Blade | MIT | 8.935 |
| Illuminate Auth | Login dan hak akses | MIT | 6.067 |
| Illuminate Pagination | Pembagian halaman | MIT | 3.002 |

| KUK | Bukti |
|---|---|
| 1.1 Unit reuse | Tabel di atas |
| 1.2 Keuntungan efisiensi | Kode sendiri 856 baris, komponen dipakai ulang 104.703 baris: 99,2% tidak perlu ditulis |
| 1.3 Lisensi | `composer licenses`: MIT, BSD-3-Clause, Apache-2.0 (semua boleh dipakai) |
| 2.1 Ketergantungan | `composer.json`, `composer show --tree` |
| 2.2 Tidak obsolete | `composer outdated --direct`, `composer audit` |
| 2.3 Program terhubung library | Semua class di `app/` |
| 3.1 Cara pembaruan | `composer outdated` → `composer update` → jalankan tes |
| 3.2 Pembaruan berhasil | 28-12-2026: `egulias/email-validator` 4.0.6 → 4.0.7, tes tetap lulus |

## Unit 6 – Akses Basis Data (J.620100.021.02)

| KUK | Bukti |
|---|---|
| 1.1 Simpan dan ubah data | `LoanService::borrow()`, `giveBack()` |
| 1.2 Informasi lewat query | `Item::search()`, `LoanController::index()` |
| 1.3 Indeks | `items.title`, `users.role`, dan foreign key |
| 2.1, 2.2 Library akses data | Eloquent ORM: relasi, transaksi, penguncian baris |
| 3.1 Teknologi koneksi | PDO MySQL |
| 3.2 Keamanan koneksi | Akun khusus di `database/setup.sql`, sandi di `.env` (tidak ikut Git) |
| 3.3 Hak pengguna | Database: `GRANT` di `setup.sql`. Aplikasi: `Gate` `manage-loans` |
| 4.1–4.3 Skenario, logika, performa | [Pengujian, bagian 2 dan 3](2-pengujian-dan-debugging.md) |

## Unit 7 – Dokumen Kode Program (J.620100.023.02)

| KUK | Bukti |
|---|---|
| 1.1 Modul | Lihat tabel modul di bawah |
| 1.2–1.4 Parameter, algoritma, komentar | PHPDoc di kode; [Spesifikasi, bagian 9](1-spesifikasi-dan-model.md) |
| 2.1–2.4 Dokumentasi modul dan revisi | Tabel modul dan tabel revisi di bawah |
| 3.1–3.3 Dokumentasi fungsi dan eksepsi | `@param`, `@return`, `@throws` di `LoanService` dan `functions.php` |
| 4.1 Tool | phpDocumentor |
| 4.2 Generate | `php phpDocumentor.phar -d app -d structured -t docs/api` |

| Kode | Modul | Kegunaan |
|---|---|---|
| M1 | `LoginController` | Masuk dan keluar |
| M2 | `CatalogController`, `Item`, `Book`, `Magazine` | Katalog koleksi |
| M3 | `LoanController`, `StoreLoanRequest`, `LoanService`, `Loan` | Peminjaman dan pengembalian |
| M4 | `structured/` | Program terminal terstruktur |

| Versi | Tanggal | Perubahan |
|---|---|---|
| 1.0 | 28-12-2026 | Versi pertama |

## Unit 8 – Debugging (J.620100.025.02)

| KUK | Bukti |
|---|---|
| 1.1, 1.2 Kode dan alat debugging | [Pengujian, bagian 4](2-pengujian-dan-debugging.md) |
| 2.1–2.4 Kompilasi, kriteria, catatan kesalahan | Pengujian, bagian 4 dan `storage/logs/laravel.log` |
| 3.1, 3.2 Perbaikan | Pengujian, tabel "Catatan kesalahan" |

## Unit 9 – Pengujian Unit Program (J.620100.033.02)

| KUK | Bukti |
|---|---|
| 1.1–1.3 Prosedur, tools, standar | [Pengujian, bagian 1](2-pengujian-dan-debugging.md) |
| 2.1–2.3 Kebutuhan, variasi, skenario | Pengujian, bagian 1 dan 2 |
| 3.1, 3.2 Data uji | `database/factories`, data provider di `tests/` |
| 4.1–4.3 Skenario, algoritma, pelaksanaan | Pengujian, bagian 1 dan 2 |
| 5.1–5.4 Hasil, analisis, laporan, perbaikan | Pengujian, bagian 2 sampai 4 |

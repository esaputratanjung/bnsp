# Pengujian dan Debugging (Unit 6, 8, 9)

## 1. Rencana uji

| Hal | Isi |
|---|---|
| Posisi dalam SDLC | Tahap uji pada Waterfall, setelah kode selesai; diulang setiap kode berubah |
| Tools | PHPUnit 12, `php -l` (sintaks), Laravel Pint (gaya kode) |
| Standar lulus | Semua tes hijau, tidak ada salah sintaks |
| Kondisi | Database uji kosong setiap tes (`RefreshDatabase`), tanggal dibekukan di 28-12-2026 |
| Data uji | Dibangkitkan `database/factories`, bukan data asli |

Algoritma setiap tes: **siapkan data → jalankan → bandingkan hasil dengan harapan**.

Prosedur:

```powershell
php artisan test
```

## 2. Skenario dan hasil

| No | Skenario | Harapan | Tes | Hasil |
|---|---|---|---|---|
| 1 | Pinjam pada tanggal biasa, ganti tahun, tahun kabisat | Kembali tepat +7 hari | `Unit/LoanTest` | Lulus |
| 2 | Cek terlambat pada hari-H, lewat sehari, sudah kembali | Hanya yang lewat dan belum kembali | `Unit/LoanTest` | Lulus |
| 3 | Baris `book`, `magazine`, jenis lain | Menjadi class yang tepat | `Unit/ItemTest` | Lulus |
| 4 | Tulis, baca, urut, dan file rusak | Data sama; file rusak = eksepsi | `Unit/StructuredCatalogTest` | Lulus |
| 5 | Masuk benar, sandi salah, 6 kali mencoba | Masuk; ditolak; diblokir | `Feature/LoginTest` | Lulus |
| 6 | Tamu membuka katalog | Diarahkan ke halaman masuk | `Feature/CatalogTest` | Lulus |
| 7 | Katalog urut judul, pencarian, gambar sampul, judul berisi `<script>` | Urut; tersaring; sampul sesuai judul atau sampul umum; tampil sebagai teks | `Feature/CatalogTest` | Lulus |
| 8 | Anggota membuka halaman petugas | Ditolak (403) | `Feature/LoanTest` | Lulus |
| 9 | Petugas meminjamkan dua koleksi | Tersimpan, stok berkurang | `Feature/LoanTest` | Lulus |
| 10 | Salah satu koleksi habis | Tidak ada data yang berubah | `Feature/LoanTest` | Lulus |
| 11 | Enam variasi input salah | Ditolak dengan pesan | `Feature/LoanTest` | Lulus |
| 12 | Tombol kembali ditekan dua kali | Stok bertambah sekali saja | `Feature/LoanTest` | Lulus |

Hasil 29-12-2026, setelah tampilan diperbarui: **35 tes, 104 pemeriksaan, semua lulus** di SQLite.
Hasil 28-12-2026, sebelum tampilan diperbarui: 34 tes lulus di SQLite dan di MySQL 8.4.

## 3. Uji performa database

Diukur 28-12-2026 di MySQL 8.4 dengan 20.000 koleksi dan 100 peminjaman (median 20 kali).

| Query | Cara | Baris dibaca / jumlah query | Waktu |
|---|---|---|---|
| Katalog urut judul, 10 baris | Tanpa indeks (`type=ALL`, filesort) | ± 20.137 baris | 40,31 ms |
| | **Dengan indeks `title`** (`type=index`) | 10 baris | **1,59 ms** |
| Daftar 10 peminjaman | Relasi diambil satu per satu (N+1) | 31 query | 92,95 ms |
| | **`Loan::with(...)`** | 4 query | **18,20 ms** |

Memori puncak program pengukur: 44,2 MB.

Uji serentak: 6 proses meminjam stok terakhir pada saat yang sama. Hasil: 1 berhasil,
5 mendapat `ItemUnavailableException`, stok akhir 0. Penguncian baris (`lockForUpdate`) bekerja.

Batasan: pencarian `LIKE '%kata%'` tidak memakai indeks. Jika koleksi sangat banyak, ganti ke indeks FULLTEXT.

## 4. Debugging

| Alat | Kegunaan |
|---|---|
| `storage/logs/laravel.log` | Catatan semua kesalahan |
| Halaman error Laravel (`APP_DEBUG=true`) | Pesan, file, dan baris penyebab |
| `dump()` / `dd()` | Melihat isi variabel |
| `php artisan tinker` | Mencoba kode langsung |
| `Model::shouldBeStrict()` | Query N+1 langsung menjadi error saat development |

Kriteria lulus build: `php -l` bersih, `composer validate` bersih, Pint lulus.
Kriteria eksekusi: semua tes hijau dan alur di browser berjalan tanpa error.

### Catatan kesalahan yang ditemukan

| No | Gejala | Penyebab | Perbaikan |
|---|---|---|---|
| 1 | Katalog error 500: `View [default] not found` | Nama tampilan paginasi salah | Diganti `pagination::bootstrap-4` |
| 2 | Tes judul `<script>` lulus padahal halaman error | Tes tidak memeriksa status halaman | Ditambah `assertOk()` |
| 3 | `composer validate`: lock file tidak cocok | `composer.json` diubah tanpa update | `composer update` |
| 4 | `composer setup` bisa mengisi akun demo di server produksi | Opsi `--force` melewati konfirmasi | `--force` dihapus |

Setelah setiap perbaikan, semua tes dijalankan ulang.

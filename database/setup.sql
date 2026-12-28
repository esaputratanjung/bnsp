-- Jalankan sekali sebagai root MySQL untuk menyiapkan database aplikasi.
-- Akun ini hanya bisa masuk dari komputer sendiri dan hanya punya hak di satu database.
-- Kata sandi ini untuk demo lokal. Ganti di sini dan di file .env jika dipakai sungguhan.

CREATE DATABASE IF NOT EXISTS perpustakaan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'perpustakaan'@'localhost' IDENTIFIED BY 'perpustakaan';

-- Hak minimum: baca/tulis data, ditambah hak struktur tabel untuk migrasi Laravel.
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, DROP, INDEX, REFERENCES
    ON perpustakaan.* TO 'perpustakaan'@'localhost';

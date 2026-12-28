<?php

namespace App\Contracts;

/**
 * Kontrak untuk semua benda yang bisa dipinjam dari perpustakaan.
 */
interface Borrowable
{
    /**
     * Apakah masih ada stok yang bisa dipinjam?
     */
    public function isAvailable(): bool;

    /**
     * Nama jenis koleksi, misalnya "Buku".
     */
    public function typeLabel(): string;

    /**
     * Keterangan singkat koleksi untuk katalog.
     */
    public function description(): string;
}

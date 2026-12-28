<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data contoh untuk demonstrasi. Kata sandi semua akun: "password".
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->officer()->create(['name' => 'Petugas Demo', 'email' => 'petugas@perpustakaan.test']);
        User::factory()->create(['name' => 'Anggota Demo', 'email' => 'anggota@perpustakaan.test']);
        User::factory(4)->create();

        // [jenis, judul, pembuat, tahun, edisi, stok]
        $items = [
            ['book', 'Laskar Pelangi', 'Andrea Hirata', 2005, null, 3],
            ['book', 'Bumi Manusia', 'Pramoedya Ananta Toer', 1980, null, 2],
            ['book', 'Negeri 5 Menara', 'Ahmad Fuadi', 2009, null, 2],
            ['book', 'Perahu Kertas', 'Dee Lestari', 2009, null, 1],
            ['book', 'Ronggeng Dukuh Paruk', 'Ahmad Tohari', 1982, null, 1],
            ['book', 'Cantik Itu Luka', 'Eka Kurniawan', 2002, null, 0],
            ['book', 'Laut Bercerita', 'Leila S. Chudori', 2017, null, 2],
            ['book', 'Clean Code', 'Robert C. Martin', 2008, null, 1],
            ['book', 'Refactoring', 'Martin Fowler', 1999, null, 1],
            ['magazine', 'National Geographic Indonesia', 'Kompas Gramedia', 2019, '05', 2],
            ['magazine', 'Bobo', 'Kompas Gramedia', 2020, '12', 4],
            ['magazine', 'Tempo', 'Tempo Inti Media', 2021, '31', 1],
        ];

        foreach ($items as [$type, $title, $creator, $year, $edition, $stock]) {
            Item::create(compact('type', 'title', 'creator', 'year', 'edition', 'stock'));
        }
    }
}

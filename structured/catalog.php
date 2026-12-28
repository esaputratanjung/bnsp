<?php

/**
 * Program katalog sederhana di terminal (paradigma terstruktur).
 *
 * Jalankan: php structured/catalog.php
 */

require __DIR__.'/functions.php';

$file = __DIR__.'/catalog.json';

try {
    $catalog = readCatalog($file);

    do {
        echo PHP_EOL.'1. Tambah buku | 2. Urut judul | 3. Urut tahun | 0. Keluar'.PHP_EOL;
        $choice = ask('Pilihan: ');

        switch ($choice) {
            case '1':
                $catalog[] = [
                    'title' => askRequired('Judul: '),
                    'author' => askRequired('Penulis: '),
                    'year' => askYear('Tahun terbit: '),
                ];
                saveCatalog($file, $catalog);
                echo 'Buku disimpan.'.PHP_EOL;
                break;
            case '2':
                printCatalog(sortCatalog($catalog, 'title'));
                break;
            case '3':
                printCatalog(sortCatalog($catalog, 'year'));
                break;
            case '0':
                echo 'Selesai.'.PHP_EOL;
                break;
            default:
                echo 'Pilihan tidak dikenal.'.PHP_EOL;
        }
    } while ($choice !== '0');
} catch (JsonException) {
    exit("File {$file} rusak. Perbaiki atau hapus file itu.".PHP_EOL);
} catch (RuntimeException $exception) {
    exit($exception->getMessage().PHP_EOL);
}

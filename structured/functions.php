<?php

/**
 * Kumpulan prosedur dan fungsi untuk program katalog sederhana (paradigma terstruktur).
 *
 * Fungsi   = mengembalikan nilai.
 * Prosedur = menjalankan perintah tanpa mengembalikan nilai (void).
 *
 * Katalog adalah array 2 dimensi: baris = buku, kolom = title, author, year.
 */

/**
 * Fungsi: baca katalog dari file JSON. File belum ada = katalog kosong.
 *
 * @return list<array{title: string, author: string, year: int}>
 *
 * @throws JsonException Jika isi file rusak
 */
function readCatalog(string $file): array
{
    if (! file_exists($file)) {
        return [];
    }

    return json_decode(file_get_contents($file), associative: true, flags: JSON_THROW_ON_ERROR);
}

/**
 * Prosedur: tulis katalog ke file JSON.
 *
 * @param  list<array{title: string, author: string, year: int}>  $catalog
 *
 * @throws RuntimeException Jika file tidak bisa ditulis
 */
function saveCatalog(string $file, array $catalog): void
{
    $json = json_encode($catalog, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

    if (@file_put_contents($file, $json, LOCK_EX) === false) {
        throw new RuntimeException("File {$file} tidak bisa ditulis.");
    }
}

/**
 * Fungsi: urutkan katalog dari kecil ke besar menurut satu kolom.
 *
 * @param  list<array{title: string, author: string, year: int}>  $catalog
 * @param  'title'|'author'|'year'  $column
 * @return list<array{title: string, author: string, year: int}>
 */
function sortCatalog(array $catalog, string $column): array
{
    usort($catalog, fn (array $a, array $b): int => $a[$column] <=> $b[$column]);

    return $catalog;
}

/**
 * Fungsi: tahun valid = 4 angka dan tidak melebihi tahun ini.
 */
function isValidYear(string $year): bool
{
    return preg_match('/^\d{4}$/', $year) === 1 && (int) $year <= (int) date('Y');
}

/**
 * Fungsi: baca satu baris dari keyboard. Program berhenti jika input sudah habis.
 */
function ask(string $question): string
{
    echo $question;
    $answer = fgets(STDIN);

    if ($answer === false) {
        exit(PHP_EOL);
    }

    return trim($answer);
}

/**
 * Fungsi: ulangi pertanyaan sampai jawaban tidak kosong.
 */
function askRequired(string $question): string
{
    do {
        $answer = ask($question);
    } while ($answer === '');

    return $answer;
}

/**
 * Fungsi: ulangi pertanyaan sampai tahun valid.
 */
function askYear(string $question): int
{
    while (! isValidYear($year = ask($question))) {
        echo 'Tahun harus 4 angka dan tidak melebihi '.date('Y').'.'.PHP_EOL;
    }

    return (int) $year;
}

/**
 * Prosedur: tampilkan katalog ke layar.
 *
 * @param  list<array{title: string, author: string, year: int}>  $catalog
 */
function printCatalog(array $catalog): void
{
    if ($catalog === []) {
        echo 'Katalog masih kosong.'.PHP_EOL;

        return;
    }

    foreach ($catalog as $index => $book) {
        printf('%d. %s - %s (%d)'.PHP_EOL, $index + 1, $book['title'], $book['author'], $book['year']);
    }

    echo 'Jumlah buku: '.count($catalog).PHP_EOL;
}

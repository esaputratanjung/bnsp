<?php

namespace Tests\Unit;

use JsonException;
use PHPUnit\Framework\TestCase;
use RuntimeException;

require_once __DIR__.'/../../structured/functions.php';

class StructuredCatalogTest extends TestCase
{
    private const array CATALOG = [
        ['title' => 'Laskar Pelangi', 'author' => 'Andrea Hirata', 'year' => 2005],
        ['title' => 'Bumi Manusia', 'author' => 'Pramoedya Ananta Toer', 'year' => 1980],
        ['title' => 'Negeri 5 Menara', 'author' => 'Ahmad Fuadi', 'year' => 2009],
    ];

    private string $file;

    protected function setUp(): void
    {
        $this->file = tempnam(sys_get_temp_dir(), 'catalog');
    }

    protected function tearDown(): void
    {
        @unlink($this->file);
    }

    public function test_saved_catalog_can_be_read_again(): void
    {
        saveCatalog($this->file, self::CATALOG);

        $this->assertSame(self::CATALOG, readCatalog($this->file));
    }

    public function test_missing_file_gives_empty_catalog(): void
    {
        $this->assertSame([], readCatalog($this->file.'-missing'));
    }

    public function test_broken_file_throws_exception(): void
    {
        file_put_contents($this->file, '{rusak');

        $this->expectException(JsonException::class);
        readCatalog($this->file);
    }

    public function test_unwritable_file_throws_exception(): void
    {
        $this->expectException(RuntimeException::class);
        saveCatalog(sys_get_temp_dir(), self::CATALOG);
    }

    public function test_catalog_is_sorted_by_column(): void
    {
        $byTitle = array_column(sortCatalog(self::CATALOG, 'title'), 'title');
        $byYear = array_column(sortCatalog(self::CATALOG, 'year'), 'year');

        $this->assertSame(['Bumi Manusia', 'Laskar Pelangi', 'Negeri 5 Menara'], $byTitle);
        $this->assertSame([1980, 2005, 2009], $byYear);
    }

    public function test_year_must_be_four_digits_and_not_in_the_future(): void
    {
        $this->assertTrue(isValidYear(date('Y')));
        $this->assertFalse(isValidYear((string) (date('Y') + 1)));
        $this->assertFalse(isValidYear('99'));
        $this->assertFalse(isValidYear('abcd'));
    }
}

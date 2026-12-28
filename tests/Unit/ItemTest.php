<?php

namespace Tests\Unit;

use App\Contracts\Borrowable;
use App\Models\Book;
use App\Models\Item;
use App\Models\Magazine;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ItemTest extends TestCase
{
    /**
     * Polymorphism: satu pemanggilan, hasil berbeda sesuai jenis koleksi.
     */
    #[DataProvider('itemTypes')]
    public function test_row_becomes_the_right_class(string $type, string $class, string $label, string $description): void
    {
        $item = (new Item)->newFromBuilder([
            'type' => $type, 'creator' => 'Budi', 'year' => 2020, 'edition' => '05', 'stock' => 1,
        ]);

        $this->assertInstanceOf($class, $item);
        $this->assertInstanceOf(Borrowable::class, $item);
        $this->assertSame($label, $item->typeLabel());
        $this->assertSame($description, $item->description());
    }

    public static function itemTypes(): array
    {
        return [
            'buku' => ['book', Book::class, 'Buku', 'Karya Budi, terbit 2020'],
            'majalah' => ['magazine', Magazine::class, 'Majalah', 'Edisi 05, Budi 2020'],
            'jenis lain' => ['map', Item::class, 'Koleksi', 'Budi (2020)'],
        ];
    }

    public function test_item_is_available_only_when_in_stock(): void
    {
        $this->assertTrue((new Book(['stock' => 1]))->isAvailable());
        $this->assertFalse((new Book(['stock' => 0]))->isAvailable());
    }
}

<?php

namespace App\Models;

use App\Contracts\Borrowable;
use Database\Factories\ItemFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Koleksi perpustakaan (class induk).
 *
 * Semua jenis koleksi disimpan di satu tabel `items`. Kolom `type` menentukan
 * class anak yang dipakai: {@see Book} atau {@see Magazine}.
 *
 * @property int $id
 * @property string $type
 * @property string $title
 * @property string $creator
 * @property int $year
 * @property string|null $edition
 * @property int $stock
 */
class Item extends Model implements Borrowable
{
    /** @use HasFactory<ItemFactory> */
    use HasFactory;

    /** Pasangan nilai kolom `type` dengan class anaknya. */
    private const array TYPES = [
        'book' => Book::class,
        'magazine' => Magazine::class,
    ];

    protected $table = 'items';

    protected $fillable = ['type', 'title', 'creator', 'year', 'edition', 'stock'];

    public function isAvailable(): bool
    {
        return $this->stock > 0;
    }

    public function typeLabel(): string
    {
        return 'Koleksi';
    }

    public function description(): string
    {
        return "{$this->creator} ({$this->year})";
    }

    /**
     * Lokasi gambar sampul. Nama file mengikuti judul, misalnya "Clean Code" => clean-code.svg.
     * Koleksi tanpa gambar memakai sampul umum.
     */
    public function coverPath(): string
    {
        $path = 'images/covers/'.Str::slug($this->title).'.svg';

        return is_file(public_path($path)) ? $path : 'images/covers/default.svg';
    }

    /**
     * Saring koleksi berdasarkan judul atau pembuat. Kata kunci kosong = semua koleksi.
     *
     * @param  Builder<Item>  $query
     */
    #[Scope]
    protected function search(Builder $query, ?string $keyword): void
    {
        if (blank($keyword)) {
            return;
        }

        $query->whereAny(['title', 'creator'], 'like', "%{$keyword}%");
    }

    /**
     * Ubah baris database menjadi objek class anak sesuai kolom `type`.
     *
     * Method bawaan Eloquent ini di-override agar polymorphism berjalan otomatis:
     * baris bertipe "book" menjadi objek Book, "magazine" menjadi objek Magazine.
     */
    public function newFromBuilder($attributes = [], $connection = null): static
    {
        $class = self::TYPES[((array) $attributes)['type'] ?? ''] ?? static::class;

        if ($this instanceof $class) {
            return parent::newFromBuilder($attributes, $connection);
        }

        return (new $class)->newFromBuilder($attributes, $connection);
    }

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'stock' => 'integer',
        ];
    }
}

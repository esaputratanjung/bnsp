<?php

namespace App\Exceptions;

use App\Models\Item;
use RuntimeException;

/**
 * Terjadi saat koleksi yang akan dipinjam sudah habis stoknya.
 */
class ItemUnavailableException extends RuntimeException
{
    public function __construct(Item $item)
    {
        parent::__construct("Stok \"{$item->title}\" sudah habis.");
    }
}

<?php

namespace App\Models;

/**
 * Koleksi berjenis buku.
 */
class Book extends Item
{
    public function typeLabel(): string
    {
        return 'Buku';
    }

    public function description(): string
    {
        return "Karya {$this->creator}, terbit {$this->year}";
    }
}

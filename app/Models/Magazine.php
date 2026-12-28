<?php

namespace App\Models;

/**
 * Koleksi berjenis majalah. Majalah punya nomor edisi.
 */
class Magazine extends Item
{
    public function typeLabel(): string
    {
        return 'Majalah';
    }

    public function description(): string
    {
        return "Edisi {$this->edition}, {$this->creator} {$this->year}";
    }
}

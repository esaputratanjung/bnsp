<?php

namespace App\Enums;

/**
 * Peran pengguna aplikasi. Peran menentukan hak akses setiap pengguna.
 */
enum UserRole: string
{
    case Officer = 'officer';
    case Member = 'member';

    /**
     * Nama peran yang ditampilkan di layar.
     */
    public function label(): string
    {
        return match ($this) {
            self::Officer => 'Petugas',
            self::Member => 'Anggota',
        };
    }
}

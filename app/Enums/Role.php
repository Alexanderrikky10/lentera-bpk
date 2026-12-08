<?php

namespace App\Enums;

enum Role: string
{
    case Superuser = 'superuser';
    case Admin = 'admin';

    /**
     * Label peran untuk ditampilkan di antarmuka.
     */
    public function label(): string
    {
        return match ($this) {
            self::Superuser => 'Superuser',
            self::Admin => 'Admin',
        };
    }
}

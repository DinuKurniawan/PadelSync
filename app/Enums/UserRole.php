<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case FrontDesk = 'front-desk';
    case Customer = 'customer';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Super Admin / Owner',
            self::FrontDesk => 'Front Desk / Kasir',
            self::Customer => 'Pelanggan',
        };
    }

    public function managesClub(): bool
    {
        return $this !== self::Customer;
    }

    public function isOwner(): bool
    {
        return $this === self::Admin;
    }
}

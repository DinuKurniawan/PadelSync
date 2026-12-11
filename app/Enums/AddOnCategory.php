<?php

namespace App\Enums;

enum AddOnCategory: string
{
    case Rental = 'rental';
    case Purchase = 'purchase';

    public function label(): string
    {
        return match ($this) {
            self::Rental => 'Sewa',
            self::Purchase => 'Beli',
        };
    }
}

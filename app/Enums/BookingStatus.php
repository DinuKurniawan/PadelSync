<?php

namespace App\Enums;

enum BookingStatus: string
{
    case Pending = 'pending';
    case Booked = 'booked';
    case CheckedIn = 'checked-in';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu bayar',
            self::Booked => 'Terkonfirmasi',
            self::CheckedIn => 'Sudah hadir',
            self::Cancelled => 'Dibatalkan',
        };
    }
}

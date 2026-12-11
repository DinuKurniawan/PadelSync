<?php

namespace App\Enums;

enum CourtType: string
{
    case Indoor = 'indoor';
    case SemiOutdoor = 'semi-outdoor';
    case Outdoor = 'outdoor';

    public function label(): string
    {
        return match ($this) {
            self::Indoor => 'Indoor',
            self::SemiOutdoor => 'Semi-Outdoor',
            self::Outdoor => 'Outdoor',
        };
    }
}

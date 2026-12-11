<?php

namespace App\Enums;

enum DominantHand: string
{
    case RightHand = 'right';
    case LeftHand = 'left';

    public function label(): string
    {
        return match ($this) {
            self::RightHand => 'Kanan (Right-handed)',
            self::LeftHand => 'Kiri (Left-handed)',
        };
    }
}

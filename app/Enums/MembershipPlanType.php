<?php

namespace App\Enums;

enum MembershipPlanType: string
{
    case Subscription = 'subscription';
    case Credit = 'credit';

    public function label(): string
    {
        return match ($this) {
            self::Subscription => 'Langganan bulanan',
            self::Credit => 'Paket kredit jam',
        };
    }
}

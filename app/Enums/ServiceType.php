<?php

namespace App\Enums;

enum ServiceType: string
{
    case LAND = 'land';
    case SEA = 'sea';
    case AIR = 'air';

    public function label(): string
    {
        return match ($this) {
            self::LAND => 'Darat',
            self::SEA => 'Laut',
            self::AIR => 'Udara',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::LAND => 'neutral',
            self::SEA => 'info',
            self::AIR => 'primary',
        };
    }
}

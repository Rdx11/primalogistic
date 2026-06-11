<?php

namespace App\Enums;

enum VehicleType: string
{
    case TRUCK = 'truck';
    case PICKUP = 'pickup';
    case MOTORCYCLE = 'motorcycle';

    public function label(): string
    {
        return match ($this) {
            self::TRUCK => 'Truk Besar',
            self::PICKUP => 'Pickup',
            self::MOTORCYCLE => 'Motor',
        };
    }

    public function color(): string
    {
        return 'neutral';
    }

    public function maxCapacityKg(): float
    {
        return match ($this) {
            self::TRUCK => 10000.0,
            self::PICKUP => 2000.0,
            self::MOTORCYCLE => 150.0,
        };
    }
}

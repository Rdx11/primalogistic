<?php

namespace App\Enums;

enum VehicleStatus: string
{
    case AVAILABLE = 'available';
    case ON_DELIVERY = 'on_delivery';
    case MAINTENANCE = 'maintenance';

    public function label(): string
    {
        return match ($this) {
            self::AVAILABLE => 'Tersedia',
            self::ON_DELIVERY => 'Dalam Perjalanan',
            self::MAINTENANCE => 'Dalam Perawatan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::AVAILABLE => 'success',
            self::ON_DELIVERY => 'warning',
            self::MAINTENANCE => 'danger',
        };
    }
}

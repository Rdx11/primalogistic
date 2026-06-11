<?php

namespace App\Enums;

enum DriverStatus: string
{
    case AVAILABLE = 'available';
    case ON_DUTY = 'on_duty';
    case UNAVAILABLE = 'unavailable';
    case OFF_DUTY = 'off_duty';

    public function label(): string
    {
        return match ($this) {
            self::AVAILABLE => 'Available',
            self::ON_DUTY => 'On Duty',
            self::UNAVAILABLE => 'Unavailable',
            self::OFF_DUTY => 'Off Duty',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::AVAILABLE => 'green',
            self::ON_DUTY => 'blue',
            self::UNAVAILABLE => 'red',
            self::OFF_DUTY => 'gray',
        };
    }

    public function canBeAssigned(): bool
    {
        return $this === self::AVAILABLE;
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}

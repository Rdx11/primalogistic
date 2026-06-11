<?php

namespace App\Enums;

enum UserRole: string
{
    case SUPERADMIN = 'superadmin';
    case ADMIN = 'admin';
    case DISPATCHER = 'dispatcher';
    case MANAJER = 'manajer';
    case DRIVER = 'driver';
    case KLIEN = 'klien';

    public function label(): string
    {
        return match ($this) {
            self::SUPERADMIN => 'Super Administrator',
            self::ADMIN => 'Administrator',
            self::DISPATCHER => 'Dispatcher',
            self::MANAJER => 'Manajer',
            self::DRIVER => 'Driver',
            self::KLIEN => 'Klien',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::SUPERADMIN => 'Full access to all system features including system configuration',
            self::ADMIN => 'Daily operations: manage orders, documents, and drivers',
            self::DISPATCHER => 'Assign drivers, manage schedules and delivery routes',
            self::MANAJER => 'Read-only access to monitoring, reports, and KPIs',
            self::DRIVER => 'View assigned orders, update status, upload proof of delivery',
            self::KLIEN => 'Access orders through authenticated customer portal',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}

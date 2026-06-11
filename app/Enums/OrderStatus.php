<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case ASSIGNED = 'assigned';
    case ON_DELIVERY = 'on_delivery';
    case DELIVERED = 'delivered';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Menunggu Konfirmasi',
            self::CONFIRMED => 'Dikonfirmasi',
            self::ASSIGNED => 'Driver Ditugaskan',
            self::ON_DELIVERY => 'Dalam Perjalanan',
            self::DELIVERED => 'Terkirim',
            self::CANCELLED => 'Dibatalkan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'warning',
            self::CONFIRMED => 'info',
            self::ASSIGNED => 'primary',
            self::ON_DELIVERY => 'warning',
            self::DELIVERED => 'success',
            self::CANCELLED => 'danger',
        };
    }
}

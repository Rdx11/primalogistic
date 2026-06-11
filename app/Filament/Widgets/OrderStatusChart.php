<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\Order;
use Filament\Widgets\ChartWidget;

class OrderStatusChart extends ChartWidget
{
    protected ?string $heading = 'Distribusi Status Order';

    protected function getData(): array
    {
        $pending = Order::where('status', OrderStatus::PENDING)->count();
        $confirmed = Order::where('status', OrderStatus::CONFIRMED)->count();
        $onDelivery = Order::where('status', OrderStatus::ON_DELIVERY)->count();
        $delivered = Order::where('status', OrderStatus::DELIVERED)->count();
        $cancelled = Order::where('status', OrderStatus::CANCELLED)->count();

        return [
            'datasets' => [
                [
                    'label' => 'Orders',
                    'data' => [$pending, $confirmed, $onDelivery, $delivered, $cancelled],
                    'backgroundColor' => [
                        'rgba(156, 163, 175, 0.8)',
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(251, 191, 36, 0.8)',
                        'rgba(34, 197, 94, 0.8)',
                        'rgba(239, 68, 68, 0.8)',
                    ],
                ],
            ],
            'labels' => ['Pending', 'Confirmed', 'On Delivery', 'Delivered', 'Cancelled'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}

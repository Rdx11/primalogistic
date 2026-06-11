<?php

namespace App\Listeners;

use App\Events\OrderStatusUpdated;
use App\Models\ActivityLog;
use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Throwable;

class LogOrderStatusUpdatedActivity implements ShouldQueue
{
    public string $queue = 'notifications';

    public function handle(OrderStatusUpdated $event): void
    {
        ActivityLog::create([
            'user_id' => $event->updatedBy,
            'action' => 'order.status_updated',
            'subject_type' => Order::class,
            'subject_id' => $event->order->id,
            'properties' => [
                'order_code' => $event->order->order_code,
                'from' => $event->previousStatus->value,
                'to' => $event->newStatus->value,
            ],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function failed(OrderStatusUpdated $event, Throwable $exception): void
    {
        Log::error('Failed to log order status updated activity', [
            'order_id' => $event->order->id,
            'previous_status' => $event->previousStatus->value,
            'new_status' => $event->newStatus->value,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);
    }
}

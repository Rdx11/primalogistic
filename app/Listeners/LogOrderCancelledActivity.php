<?php

namespace App\Listeners;

use App\Events\OrderCancelled;
use App\Models\ActivityLog;
use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Throwable;

class LogOrderCancelledActivity implements ShouldQueue
{
    public string $queue = 'notifications';

    public function handle(OrderCancelled $event): void
    {
        ActivityLog::create([
            'user_id' => $event->cancelledBy,
            'action' => 'order.cancelled',
            'subject_type' => Order::class,
            'subject_id' => $event->order->id,
            'properties' => [
                'order_code' => $event->order->order_code,
                'reason' => $event->reason,
            ],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function failed(OrderCancelled $event, Throwable $exception): void
    {
        Log::error('Failed to log order cancelled activity', [
            'order_id' => $event->order->id,
            'reason' => $event->reason,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);
    }
}

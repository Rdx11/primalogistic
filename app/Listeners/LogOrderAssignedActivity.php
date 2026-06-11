<?php

namespace App\Listeners;

use App\Events\OrderAssigned;
use App\Models\ActivityLog;
use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Throwable;

class LogOrderAssignedActivity implements ShouldQueue
{
    public string $queue = 'notifications';

    public function handle(OrderAssigned $event): void
    {
        ActivityLog::create([
            'user_id' => $event->assignedBy,
            'action' => 'order.assigned',
            'subject_type' => Order::class,
            'subject_id' => $event->order->id,
            'properties' => [
                'order_code' => $event->order->order_code,
                'driver_id' => $event->assignment->driver_id,
                'vehicle_id' => $event->assignment->vehicle_id,
            ],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function failed(OrderAssigned $event, Throwable $exception): void
    {
        Log::error('Failed to log order assigned activity', [
            'order_id' => $event->order->id,
            'assignment_id' => $event->assignment->id,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);
    }
}

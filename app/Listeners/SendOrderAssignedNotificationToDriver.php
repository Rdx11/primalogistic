<?php

namespace App\Listeners;

use App\Events\OrderAssigned;
use App\Notifications\OrderAssignedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Throwable;

class SendOrderAssignedNotificationToDriver implements ShouldQueue
{
    public string $queue = 'notifications';

    public function handle(OrderAssigned $event): void
    {
        $driver = $event->assignment->driver()->with('user')->first();

        if ($driver && $driver->user) {
            Notification::send($driver->user, new OrderAssignedNotification($event->order));
        }
    }

    public function failed(OrderAssigned $event, Throwable $exception): void
    {
        Log::error('Failed to send order assigned notification to driver', [
            'order_id' => $event->order->id,
            'driver_id' => $event->assignment->driver_id,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);
    }
}

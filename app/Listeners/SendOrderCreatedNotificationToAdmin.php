<?php

namespace App\Listeners;

use App\Events\OrderCreated;
use App\Notifications\OrderCreatedNotification;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Throwable;

class SendOrderCreatedNotificationToAdmin implements ShouldQueue
{
    public string $queue = 'notifications';

    public function handle(OrderCreated $event): void
    {
        $adminUsers = User::role(['admin', 'dispatcher'])
            ->active()
            ->get();

        if ($adminUsers->isNotEmpty()) {
            Notification::send($adminUsers, new OrderCreatedNotification($event->order));
        }
    }

    public function failed(OrderCreated $event, Throwable $exception): void
    {
        Log::error('Failed to send order created notification to admin', [
            'order_id' => $event->order->id,
            'order_code' => $event->order->order_code,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);
    }
}

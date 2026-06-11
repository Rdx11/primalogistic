<?php

namespace App\Listeners;

use App\Enums\OrderStatus;
use App\Events\OrderStatusUpdated;
use App\Mail\OrderDeliveredMail;
use App\Mail\OrderStatusUpdatedMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendOrderStatusUpdatedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(OrderStatusUpdated $event): void
    {
        $order = $event->order->load(['client', 'activeAssignment.driver.user']);

        // If status is DELIVERED, send special delivered email
        if ($event->newStatus === OrderStatus::DELIVERED) {
            $this->sendDeliveredEmail($order);
            return;
        }

        // Send status update email to client
        if ($order->client && $order->client->email) {
            Mail::to($order->client->email)
                ->send(new OrderStatusUpdatedMail($order, $event->oldStatus, $event->newStatus));
        }

        // Send to driver if assigned
        if ($order->activeAssignment && 
            $order->activeAssignment->driver && 
            $order->activeAssignment->driver->user && 
            $order->activeAssignment->driver->user->email) {
            Mail::to($order->activeAssignment->driver->user->email)
                ->send(new OrderStatusUpdatedMail($order, $event->oldStatus, $event->newStatus));
        }
    }

    /**
     * Send delivered email
     */
    protected function sendDeliveredEmail(mixed $order): void
    {
        // Send to client
        if ($order->client && $order->client->email) {
            Mail::to($order->client->email)
                ->send(new OrderDeliveredMail($order));
        }

        // Send to admin
        $adminEmail = config('mail.admin_email');
        if ($adminEmail) {
            Mail::to($adminEmail)
                ->send(new OrderDeliveredMail($order));
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(OrderStatusUpdated $event, \Throwable $exception): void
    {
        \Log::error('Failed to send order status updated notification', [
            'order_id' => $event->order->id,
            'old_status' => $event->oldStatus->value,
            'new_status' => $event->newStatus->value,
            'error' => $exception->getMessage(),
        ]);
    }
}

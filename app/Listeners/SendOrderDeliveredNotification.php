<?php

namespace App\Listeners;

use App\Events\OrderDelivered;
use App\Mail\OrderDeliveredMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendOrderDeliveredNotification implements ShouldQueue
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
    public function handle(OrderDelivered $event): void
    {
        $order = $event->order->load(['client']);

        // Send email to client
        if ($order->client && $order->client->email) {
            Mail::to($order->client->email)
                ->send(new OrderDeliveredMail($order));
        }

        // Send email to admin for reporting
        $adminEmail = config('mail.admin_email');
        if ($adminEmail) {
            Mail::to($adminEmail)
                ->send(new OrderDeliveredMail($order));
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(OrderDelivered $event, \Throwable $exception): void
    {
        \Log::error('Failed to send order delivered notification', [
            'order_id' => $event->order->id,
            'error' => $exception->getMessage(),
        ]);
    }
}

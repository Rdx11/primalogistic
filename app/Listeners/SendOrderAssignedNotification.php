<?php

namespace App\Listeners;

use App\Events\OrderAssigned;
use App\Mail\OrderAssignedMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendOrderAssignedNotification implements ShouldQueue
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
    public function handle(OrderAssigned $event): void
    {
        $order = $event->order->load(['client']);
        $assignment = $event->assignment->load(['driver.user', 'vehicle']);

        // Send email to client
        if ($order->client && $order->client->email) {
            Mail::to($order->client->email)
                ->send(new OrderAssignedMail($order, $assignment));
        }

        // Send email to driver
        if ($assignment->driver && $assignment->driver->user && $assignment->driver->user->email) {
            Mail::to($assignment->driver->user->email)
                ->send(new OrderAssignedMail($order, $assignment));
        }

        // Send email to carrier (if different from driver)
        if ($assignment->carrier && $assignment->carrier->email) {
            Mail::to($assignment->carrier->email)
                ->send(new OrderAssignedMail($order, $assignment));
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(OrderAssigned $event, \Throwable $exception): void
    {
        \Log::error('Failed to send order assigned notification', [
            'order_id' => $event->order->id,
            'assignment_id' => $event->assignment->id,
            'error' => $exception->getMessage(),
        ]);
    }
}

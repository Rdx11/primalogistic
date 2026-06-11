<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class OrderAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly Order $order
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Anda Mendapat Tugas Pengiriman',
            'message' => "Order {$this->order->order_code} ditugaskan kepada Anda. Tujuan: {$this->order->destination_address}",
            'order_code' => $this->order->order_code,
            'order_id' => $this->order->id,
            'type' => 'order_assigned',
        ];
    }
}

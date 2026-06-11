<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class OrderCreatedNotification extends Notification implements ShouldQueue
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
            'title' => 'Order Baru Masuk',
            'message' => "Order {$this->order->order_code} dari {$this->order->client->company_name} telah dibuat dan menunggu konfirmasi.",
            'order_code' => $this->order->order_code,
            'order_id' => $this->order->id,
            'type' => 'order_created',
        ];
    }
}

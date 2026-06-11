<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\OrderAssignment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderAssignedMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Order $order,
        public OrderAssignment $assignment
    ) {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Driver Telah Ditugaskan untuk Order #{$this->order->order_code}",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.orders.assigned',
            with: [
                'order' => $this->order,
                'assignment' => $this->assignment,
                'driver' => $this->assignment->driver,
                'vehicle' => $this->assignment->vehicle,
                'trackingUrl' => route('tracking.show', ['orderCode' => $this->order->order_code]),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

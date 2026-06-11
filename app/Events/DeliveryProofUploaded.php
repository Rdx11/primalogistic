<?php

namespace App\Events;

use App\Models\Order;
use App\Models\TrackingLog;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DeliveryProofUploaded
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly Order $order,
        public readonly TrackingLog $trackingLog,
        public readonly int $uploadedBy,
    ) {}
}

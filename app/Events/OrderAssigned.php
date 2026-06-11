<?php

namespace App\Events;

use App\Models\Order;
use App\Models\OrderAssignment;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderAssigned
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly Order $order,
        public readonly OrderAssignment $assignment,
        public readonly int $assignedBy,
    ) {}
}

<?php

namespace App\Listeners;

use App\Enums\VehicleStatus;
use App\Events\OrderDelivered;
use App\Models\Vehicle;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Throwable;

class UpdateVehicleStatusOnDelivered implements ShouldQueue
{
    public string $queue = 'notifications';

    public function handle(OrderDelivered $event): void
    {
        $activeAssignment = $event->order->activeAssignment;

        if ($activeAssignment && $activeAssignment->vehicle_id) {
            Vehicle::where('id', $activeAssignment->vehicle_id)
                ->update(['status' => VehicleStatus::AVAILABLE]);
        }
    }

    public function failed(OrderDelivered $event, Throwable $exception): void
    {
        Log::error('Failed to update vehicle status on delivered', [
            'order_id' => $event->order->id,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);
    }
}

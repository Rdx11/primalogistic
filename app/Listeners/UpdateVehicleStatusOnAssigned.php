<?php

namespace App\Listeners;

use App\Enums\VehicleStatus;
use App\Events\OrderAssigned;
use App\Models\Vehicle;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Throwable;

class UpdateVehicleStatusOnAssigned implements ShouldQueue
{
    public string $queue = 'notifications';

    public function handle(OrderAssigned $event): void
    {
        Vehicle::where('id', $event->assignment->vehicle_id)
            ->update(['status' => VehicleStatus::ON_DELIVERY]);
    }

    public function failed(OrderAssigned $event, Throwable $exception): void
    {
        Log::error('Failed to update vehicle status on assigned', [
            'order_id' => $event->order->id,
            'vehicle_id' => $event->assignment->vehicle_id,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);
    }
}

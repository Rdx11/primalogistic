<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Events\OrderAssigned;
use App\Exceptions\Domain\DriverLicenseExpiredException;
use App\Exceptions\Domain\DriverNotAvailableException;
use App\Exceptions\Domain\OrderAlreadyAssignedException;
use App\Exceptions\Domain\VehicleNotAvailableException;
use App\Models\Driver;
use App\Models\Order;
use App\Models\OrderAssignment;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;

class OrderAssignmentService
{
    public function __construct(
        protected OrderStatusService $statusService
    ) {}

    /**
     * Assign driver and vehicle to order
     */
    public function assignDriver(
        Order $order,
        Driver $driver,
        Vehicle $vehicle,
        ?\DateTime $estimatedArrival = null,
        ?string $notes = null
    ): OrderAssignment {
        // Validations
        $this->validateOrderCanBeAssigned($order);
        $this->validateDriverAvailability($driver);
        $this->validateDriverLicense($driver);
        $this->validateVehicleAvailability($vehicle);

        return DB::transaction(function () use ($order, $driver, $vehicle, $estimatedArrival, $notes) {
            // Deactivate any existing active assignment
            $order->assignments()->where('is_active', true)->update(['is_active' => false]);

            // Create new assignment
            $assignment = OrderAssignment::create([
                'order_id' => $order->id,
                'driver_id' => $driver->id,
                'vehicle_id' => $vehicle->id,
                'carrier_id' => $driver->user->carrier_id ?? null,
                'assigned_by' => auth()->id(),
                'assigned_at' => now(),
                'estimated_arrival' => $estimatedArrival,
                'is_active' => true,
                'notes' => $notes,
            ]);

            // Update order status to ASSIGNED
            $this->statusService->updateStatus(
                $order,
                OrderStatus::ASSIGNED,
                "Driver: {$driver->user->name}, Kendaraan: {$vehicle->plate_number}"
            );

            // Trigger event
            event(new OrderAssigned($order, $assignment, auth()->id()));

            return $assignment->fresh();
        });
    }

    /**
     * Remove assignment from order
     */
    public function unassignDriver(Order $order, ?string $reason = null): bool
    {
        if (!$order->activeAssignment) {
            throw new \Exception('Order tidak memiliki assignment aktif.');
        }

        // Cannot unassign if already on delivery or delivered
        if (in_array($order->status, [OrderStatus::ON_DELIVERY, OrderStatus::DELIVERED])) {
            throw new \Exception('Tidak dapat membatalkan assignment untuk order yang sudah dalam pengiriman atau terkirim.');
        }

        return DB::transaction(function () use ($order, $reason) {
            // Deactivate assignment
            $order->activeAssignment->update([
                'is_active' => false,
                'notes' => $order->activeAssignment->notes . ($reason ? "\n\nDibatalkan: {$reason}" : ''),
            ]);

            // Revert status to CONFIRMED
            $this->statusService->updateStatus(
                $order,
                OrderStatus::CONFIRMED,
                "Assignment dibatalkan" . ($reason ? ": {$reason}" : '')
            );

            return true;
        });
    }

    /**
     * Validate order can be assigned
     */
    protected function validateOrderCanBeAssigned(Order $order): void
    {
        // Check if order already has active assignment
        if ($order->activeAssignment) {
            throw new OrderAlreadyAssignedException(
                "Order {$order->order_code} sudah memiliki driver yang ditugaskan."
            );
        }

        // Check if order is in valid status for assignment
        if (!in_array($order->status, [OrderStatus::CONFIRMED, OrderStatus::ASSIGNED])) {
            throw new \Exception(
                "Order harus berstatus CONFIRMED untuk dapat ditugaskan. Status saat ini: {$order->status->label()}"
            );
        }
    }

    /**
     * Check if driver is available
     */
    public function checkDriverAvailability(Driver $driver): bool
    {
        // Check if driver has active order assignment that is ON_DELIVERY
        $activeOrders = OrderAssignment::where('driver_id', $driver->id)
            ->where('is_active', true)
            ->whereHas('order', function ($query) {
                $query->where('status', OrderStatus::ON_DELIVERY);
            })
            ->count();

        return $activeOrders === 0;
    }

    /**
     * Validate driver availability
     */
    protected function validateDriverAvailability(Driver $driver): void
    {
        if (!$this->checkDriverAvailability($driver)) {
            throw new DriverNotAvailableException(
                "Driver {$driver->user->name} sedang menangani order lain yang masih dalam pengiriman."
            );
        }
    }

    /**
     * Validate driver license
     */
    protected function validateDriverLicense(Driver $driver): void
    {
        if ($driver->license_expiry < now()) {
            throw new DriverLicenseExpiredException(
                "SIM driver {$driver->user->name} sudah kadaluarsa pada " . $driver->license_expiry->format('d M Y')
            );
        }

        // Warning if license expires in 30 days
        if ($driver->license_expiry->diffInDays(now()) <= 30) {
            // You can log a warning here
            logger()->warning("SIM driver {$driver->user->name} akan kadaluarsa dalam " . $driver->license_expiry->diffInDays(now()) . " hari.");
        }
    }

    /**
     * Check if vehicle is available
     */
    public function checkVehicleAvailability(Vehicle $vehicle): bool
    {
        // Check if vehicle is in available status
        if ($vehicle->status->value !== 'available') {
            return false;
        }

        // Check if vehicle has active order assignment that is ON_DELIVERY
        $activeOrders = OrderAssignment::where('vehicle_id', $vehicle->id)
            ->where('is_active', true)
            ->whereHas('order', function ($query) {
                $query->where('status', OrderStatus::ON_DELIVERY);
            })
            ->count();

        return $activeOrders === 0;
    }

    /**
     * Validate vehicle availability
     */
    protected function validateVehicleAvailability(Vehicle $vehicle): void
    {
        if (!$this->checkVehicleAvailability($vehicle)) {
            throw new VehicleNotAvailableException(
                "Kendaraan {$vehicle->plate_number} sedang digunakan untuk order lain atau tidak tersedia."
            );
        }
    }

    /**
     * Get available drivers
     */
    public function getAvailableDrivers(): \Illuminate\Database\Eloquent\Collection
    {
        return Driver::whereHas('user', fn($q) => $q->where('is_active', true))
            ->where('license_expiry', '>', now())
            ->get()
            ->filter(fn($driver) => $this->checkDriverAvailability($driver));
    }

    /**
     * Get available vehicles
     */
    public function getAvailableVehicles(): \Illuminate\Database\Eloquent\Collection
    {
        return Vehicle::where('status', 'available')
            ->get()
            ->filter(fn($vehicle) => $this->checkVehicleAvailability($vehicle));
    }
}

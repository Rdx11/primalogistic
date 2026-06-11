<?php

namespace App\Repositories\Eloquent;

use App\Models\OrderAssignment;
use App\Repositories\Contracts\DeliveryRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class DeliveryRepository implements DeliveryRepositoryInterface
{
    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return OrderAssignment::with(['order', 'driver.user', 'vehicle'])
            ->latest('assigned_at')
            ->paginate($perPage);
    }

    public function findById(int $id): ?object
    {
        return OrderAssignment::with(['order', 'driver.user', 'vehicle', 'carrier'])
            ->find($id);
    }

    public function create(array $data): object
    {
        return OrderAssignment::create($data);
    }

    public function update(int $id, array $data): bool
    {
        return OrderAssignment::where('id', $id)->update($data);
    }

    public function delete(int $id): bool
    {
        $assignment = OrderAssignment::find($id);
        return $assignment ? $assignment->delete() : false;
    }

    public function findByDriverId(int $driverId): Collection
    {
        return OrderAssignment::where('driver_id', $driverId)
            ->with(['order', 'vehicle'])
            ->latest('assigned_at')
            ->get();
    }

    public function findByOrderId(int $orderId): ?object
    {
        return OrderAssignment::where('order_id', $orderId)
            ->where('is_active', true)
            ->with(['driver.user', 'vehicle', 'carrier'])
            ->first();
    }

    public function findActiveDeliveries(): Collection
    {
        return OrderAssignment::where('is_active', true)
            ->with(['order', 'driver.user', 'vehicle'])
            ->get();
    }

    public function findCompletedDeliveriesInDateRange(string $startDate, string $endDate): Collection
    {
        return OrderAssignment::whereHas('order', function ($query) use ($startDate, $endDate) {
            $query->where('status', 'delivered')
                ->whereBetween('delivered_at', [$startDate, $endDate]);
        })
            ->with(['order', 'driver.user', 'vehicle'])
            ->get();
    }
}

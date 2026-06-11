<?php

namespace App\Repositories\Eloquent;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class OrderRepository implements OrderRepositoryInterface
{
    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return Order::with(['client', 'materialType'])
            ->latest()
            ->paginate($perPage);
    }

    public function findById(int $id): ?object
    {
        return Order::find($id);
    }

    public function findByTrackingCode(string $trackingCode): ?object
    {
        return Order::where('order_code', $trackingCode)->first();
    }

    public function create(array $data): object
    {
        return Order::create($data);
    }

    public function update(int $id, array $data): bool
    {
        return Order::where('id', $id)->update($data);
    }

    public function delete(int $id): bool
    {
        $order = Order::find($id);
        return $order ? $order->delete() : false;
    }

    public function findByStatus(OrderStatus $status): Collection
    {
        return Order::where('status', $status)->get();
    }

    public function findByDateRange(string $startDate, string $endDate): Collection
    {
        return Order::whereBetween('created_at', [$startDate, $endDate])->get();
    }

    public function searchByCustomerName(string $customerName): Collection
    {
        return Order::whereHas('client', function ($query) use ($customerName) {
            $query->where('company_name', 'like', "%{$customerName}%");
        })->get();
    }

    public function getActiveOrders(): Collection
    {
        return Order::whereNotIn('status', [OrderStatus::DELIVERED, OrderStatus::CANCELLED])
            ->get();
    }

    public function getOrdersWithDriver(): Collection
    {
        return Order::with(['activeAssignment.driver.user'])->get();
    }

    public function getRecent(int $limit = 10): Collection
    {
        return Order::select('id', 'order_code', 'status', 'client_id', 'scheduled_at', 'created_at')
            ->with('client:id,company_name')
            ->latest()
            ->limit($limit)
            ->get();
    }
}

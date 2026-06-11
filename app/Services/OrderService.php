<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Events\OrderCancelled;
use App\Events\OrderCreated;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    /**
     * Create new order with auto-generated order code
     */
    public function createOrder(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            // Generate unique order code
            $orderCode = $this->generateOrderCode();

            // Create order
            $order = Order::create([
                'order_code' => $orderCode,
                'client_id' => $data['client_id'],
                'material_type_id' => $data['material_type_id'],
                'origin_address' => $data['origin_address'],
                'destination_address' => $data['destination_address'],
                'origin_lat' => $data['origin_lat'] ?? null,
                'origin_lng' => $data['origin_lng'] ?? null,
                'destination_lat' => $data['destination_lat'] ?? null,
                'destination_lng' => $data['destination_lng'] ?? null,
                'weight_kg' => $data['weight_kg'],
                'scheduled_at' => $data['scheduled_at'],
                'notes' => $data['notes'] ?? null,
                'status' => OrderStatus::PENDING,
                'created_by' => auth()->id(),
            ]);

            // Trigger event
            event(new OrderCreated($order, auth()->id()));

            return $order->fresh();
        });
    }

    /**
     * Cancel order with validation
     */
    public function cancelOrder(Order $order, ?string $reason = null): bool
    {
        // Validate: Cannot cancel if already delivered
        if ($order->status === OrderStatus::DELIVERED) {
            throw new \Exception('Order yang sudah terkirim tidak dapat dibatalkan.');
        }

        // Validate: Cannot cancel if already cancelled
        if ($order->status === OrderStatus::CANCELLED) {
            throw new \Exception('Order sudah dibatalkan sebelumnya.');
        }

        return DB::transaction(function () use ($order, $reason) {
            // Update status
            $order->update([
                'status' => OrderStatus::CANCELLED,
                'notes' => $order->notes . ($reason ? "\n\nAlasan pembatalan: {$reason}" : ''),
            ]);

            // If order has active assignment, deactivate it
            if ($order->activeAssignment) {
                $order->activeAssignment->update(['is_active' => false]);
            }

            // Trigger event
            event(new OrderCancelled($order, $reason ?? 'Tidak ada alasan', auth()->id()));

            return true;
        });
    }

    /**
     * Generate unique order code
     * Format: PML-YYYYMM-XXXXXX (e.g., PML-202406-A3K9RT)
     */
    protected function generateOrderCode(): string
    {
        do {
            $code = 'PML-' . now()->format('Ym') . '-' . strtoupper(Str::random(6));
        } while (Order::where('order_code', $code)->exists());

        return $code;
    }

    /**
     * Check if order can be modified
     */
    public function canModifyOrder(Order $order): bool
    {
        return !in_array($order->status, [
            OrderStatus::DELIVERED,
            OrderStatus::CANCELLED,
        ]);
    }

    /**
     * Get order statistics
     */
    public function getOrderStatistics(array $filters = []): array
    {
        $query = Order::query();

        // Apply filters
        if (isset($filters['from_date'])) {
            $query->whereDate('created_at', '>=', $filters['from_date']);
        }

        if (isset($filters['to_date'])) {
            $query->whereDate('created_at', '<=', $filters['to_date']);
        }

        if (isset($filters['client_id'])) {
            $query->where('client_id', $filters['client_id']);
        }

        return [
            'total' => $query->count(),
            'pending' => (clone $query)->where('status', OrderStatus::PENDING)->count(),
            'confirmed' => (clone $query)->where('status', OrderStatus::CONFIRMED)->count(),
            'assigned' => (clone $query)->where('status', OrderStatus::ASSIGNED)->count(),
            'on_delivery' => (clone $query)->where('status', OrderStatus::ON_DELIVERY)->count(),
            'delivered' => (clone $query)->where('status', OrderStatus::DELIVERED)->count(),
            'cancelled' => (clone $query)->where('status', OrderStatus::CANCELLED)->count(),
            'overdue' => (clone $query)
                ->whereNotIn('status', [OrderStatus::DELIVERED, OrderStatus::CANCELLED])
                ->where('scheduled_at', '<', now())
                ->count(),
        ];
    }
}

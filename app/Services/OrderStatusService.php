<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Events\OrderStatusUpdated;
use App\Models\Order;
use App\Models\TrackingLog;
use Illuminate\Support\Facades\DB;

class OrderStatusService
{
    /**
     * Status workflow transitions
     * Maps current status to allowed next statuses
     */
    protected array $allowedTransitions = [
        OrderStatus::PENDING->value => [
            OrderStatus::CONFIRMED->value,
            OrderStatus::CANCELLED->value,
        ],
        OrderStatus::CONFIRMED->value => [
            OrderStatus::ASSIGNED->value,
            OrderStatus::CANCELLED->value,
        ],
        OrderStatus::ASSIGNED->value => [
            OrderStatus::ON_DELIVERY->value,
            OrderStatus::CANCELLED->value,
        ],
        OrderStatus::ON_DELIVERY->value => [
            OrderStatus::DELIVERED->value,
        ],
        OrderStatus::DELIVERED->value => [], // Final state
        OrderStatus::CANCELLED->value => [], // Final state
    ];

    /**
     * Update order status with workflow validation
     */
    public function updateStatus(
        Order $order,
        OrderStatus $newStatus,
        ?string $notes = null,
        ?array $metadata = []
    ): bool {
        // Validate transition
        if (!$this->canTransitionTo($order->status, $newStatus)) {
            throw new \Exception(
                "Tidak dapat mengubah status dari {$order->status->label()} ke {$newStatus->label()}"
            );
        }

        return DB::transaction(function () use ($order, $newStatus, $notes, $metadata) {
            $oldStatus = $order->status;

            // Update order status
            $updateData = ['status' => $newStatus];

            // Set delivered_at when status is DELIVERED
            if ($newStatus === OrderStatus::DELIVERED) {
                $updateData['delivered_at'] = now();
            }

            $order->update($updateData);

            // Create tracking log
            TrackingLog::create([
                'order_id' => $order->id,
                'status' => $newStatus,
                'notes' => $notes,
                'latitude' => $metadata['latitude'] ?? null,
                'longitude' => $metadata['longitude'] ?? null,
                'photo_path' => $metadata['photo_path'] ?? null,
                'logged_by' => auth()->id(),
            ]);

            // Trigger event
            event(new OrderStatusUpdated($order, $oldStatus, $newStatus, auth()->id()));

            return true;
        });
    }

    /**
     * Check if status transition is allowed
     */
    public function canTransitionTo(OrderStatus $currentStatus, OrderStatus $newStatus): bool
    {
        $allowedStatuses = $this->allowedTransitions[$currentStatus->value] ?? [];
        return in_array($newStatus->value, $allowedStatuses);
    }

    /**
     * Get next valid statuses for current status
     */
    public function getNextValidStatuses(OrderStatus $currentStatus): array
    {
        $allowedValues = $this->allowedTransitions[$currentStatus->value] ?? [];
        
        return array_map(
            fn($value) => OrderStatus::from($value),
            $allowedValues
        );
    }

    /**
     * Get all possible status transitions as options array
     */
    public function getStatusTransitionOptions(OrderStatus $currentStatus): array
    {
        $nextStatuses = $this->getNextValidStatuses($currentStatus);
        
        $options = [];
        foreach ($nextStatuses as $status) {
            $options[$status->value] = $status->label();
        }
        
        return $options;
    }

    /**
     * Confirm order (PENDING -> CONFIRMED)
     */
    public function confirmOrder(Order $order, ?string $notes = null): bool
    {
        return $this->updateStatus($order, OrderStatus::CONFIRMED, $notes);
    }

    /**
     * Mark order as on delivery (ASSIGNED -> ON_DELIVERY)
     */
    public function startDelivery(Order $order, ?array $location = null): bool
    {
        return $this->updateStatus(
            $order,
            OrderStatus::ON_DELIVERY,
            'Pengiriman dimulai',
            [
                'latitude' => $location['latitude'] ?? null,
                'longitude' => $location['longitude'] ?? null,
            ]
        );
    }

    /**
     * Mark order as delivered (ON_DELIVERY -> DELIVERED)
     */
    public function completeDelivery(
        Order $order,
        ?string $receiverName = null,
        ?string $photoPath = null,
        ?array $location = null
    ): bool {
        $notes = $receiverName ? "Diterima oleh: {$receiverName}" : 'Pengiriman selesai';

        return $this->updateStatus(
            $order,
            OrderStatus::DELIVERED,
            $notes,
            [
                'photo_path' => $photoPath,
                'latitude' => $location['latitude'] ?? null,
                'longitude' => $location['longitude'] ?? null,
            ]
        );
    }
}

<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Events\OrderDelivered;
use App\Events\OrderStatusUpdated;
use App\Events\DeliveryProofUploaded;
use App\Exceptions\Domain\OrderCannotBeModifiedException;
use App\Exceptions\Domain\OrderNotFoundException;
use App\Exceptions\Domain\UnauthorizedDriverAccessException;
use App\Models\TrackingLog;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\TrackingLogRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class TrackingService
{
    private const ALLOWED_TRANSITIONS = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['assigned', 'cancelled'],
        'assigned' => ['on_delivery', 'cancelled'],
        'on_delivery' => ['delivered', 'cancelled'],
        'delivered' => [],
        'cancelled' => [],
    ];

    public function __construct(
        private readonly OrderRepositoryInterface $orderRepository,
        private readonly TrackingLogRepositoryInterface $trackingLogRepository,
    ) {}

    public function updateStatus(
        int $orderId,
        OrderStatus $newStatus,
        array $data,
        int $userId
    ): TrackingLog {
        $order = $this->orderRepository->findById($orderId);

        if (! $order) {
            throw new OrderNotFoundException();
        }

        $previousStatus = $order->status;

        $this->validateStatusTransition($previousStatus, $newStatus);

        $trackingLog = DB::transaction(function () use ($order, $newStatus, $data, $userId) {
            $updateData = ['status' => $newStatus];

            if ($newStatus === OrderStatus::DELIVERED) {
                $updateData['delivered_at'] = now();
            }

            $this->orderRepository->update($order->id, $updateData);

            $trackingLog = $this->trackingLogRepository->create([
                'order_id' => $order->id,
                'status' => $newStatus->value,
                'notes' => $data['notes'] ?? null,
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'logged_by' => $userId,
            ]);

            return $trackingLog;
        });

        event(new OrderStatusUpdated($order->fresh(), $previousStatus, $newStatus, $userId));

        if ($newStatus === OrderStatus::DELIVERED) {
            event(new OrderDelivered($order->fresh(), $trackingLog, $userId));
        }

        return $trackingLog;
    }

    public function getPublicTrackingInfo(string $orderCode): array
    {
        $order = $this->orderRepository->findByTrackingCode($orderCode);

        if (! $order) {
            throw new OrderNotFoundException();
        }

        $logs = $this->trackingLogRepository->getLogsByOrder($order->id);

        return [
            'order_code' => $order->order_code,
            'status' => $order->status->value,
            'status_label' => $order->status->label(),
            'scheduled_at' => $order->scheduled_at?->format('d M Y'),
            'delivered_at' => $order->delivered_at?->format('d M Y, H:i'),
            'timeline' => $logs->map(fn(TrackingLog $log) => [
                'status' => $log->status,
                'status_label' => OrderStatus::from($log->status)->label(),
                'notes' => $log->notes,
                'created_at' => $log->created_at->format('d M Y, H:i'),
            ])->values()->toArray(),
        ];
    }

    public function uploadDeliveryProof(
        int $orderId,
        UploadedFile $photo,
        int $driverId
    ): TrackingLog {
        $order = $this->orderRepository->findById($orderId);

        if (! $order) {
            throw new OrderNotFoundException();
        }

        if ($order->status !== OrderStatus::ON_DELIVERY) {
            throw OrderCannotBeModifiedException::fromStatus($order->status);
        }

        $activeAssignment = $order->activeAssignment;
        if (! $activeAssignment || $activeAssignment->driver_id !== $driverId) {
            throw new UnauthorizedDriverAccessException();
        }

        $path = $photo->store('delivery-proofs/' . $order->order_code, 'public');

        $trackingLog = DB::transaction(function () use ($order, $path, $driverId) {
            $trackingLog = $this->trackingLogRepository->create([
                'order_id' => $order->id,
                'status' => OrderStatus::DELIVERED->value,
                'photo_path' => $path,
                'logged_by' => $driverId,
            ]);

            $this->orderRepository->update($order->id, [
                'status' => OrderStatus::DELIVERED,
                'delivered_at' => now(),
            ]);

            return $trackingLog;
        });

        event(new DeliveryProofUploaded($order->fresh(), $trackingLog, $driverId));
        event(new OrderDelivered($order->fresh(), $trackingLog, $driverId));

        return $trackingLog;
    }

    private function validateStatusTransition(OrderStatus $currentStatus, OrderStatus $newStatus): void
    {
        $allowedStatuses = self::ALLOWED_TRANSITIONS[$currentStatus->value] ?? [];

        if (! in_array($newStatus->value, $allowedStatuses)) {
            throw OrderCannotBeModifiedException::fromStatus($currentStatus);
        }
    }
}

<?php

namespace App\Repositories\Eloquent;

use App\Models\OrderAssignment;
use App\Repositories\Contracts\OrderAssignmentRepositoryInterface;

class OrderAssignmentRepository implements OrderAssignmentRepositoryInterface
{
    public function create(array $data): object
    {
        return OrderAssignment::create($data);
    }

    public function deactivateActiveAssignments(int $orderId): bool
    {
        return OrderAssignment::where('order_id', $orderId)
            ->where('is_active', true)
            ->update(['is_active' => false]);
    }

    public function getActiveAssignment(int $orderId): ?object
    {
        return OrderAssignment::where('order_id', $orderId)
            ->where('is_active', true)
            ->latest('assigned_at')
            ->first();
    }
}

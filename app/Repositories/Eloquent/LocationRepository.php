<?php

namespace App\Repositories\Eloquent;

use App\Models\Location;
use Illuminate\Database\Eloquent\Collection;

class LocationRepository
{
    public function create(array $data): object
    {
        return Location::create($data);
    }

    public function findByOrderId(int $orderId): Collection
    {
        return Location::where('order_id', $orderId)
            ->orderBy('recorded_at', 'desc')
            ->get();
    }

    public function getLatestLocation(int $orderId): ?object
    {
        return Location::where('order_id', $orderId)
            ->latest('recorded_at')
            ->first();
    }

    public function getLocationHistory(int $orderId, int $limit = 50): Collection
    {
        return Location::where('order_id', $orderId)
            ->orderBy('recorded_at', 'desc')
            ->limit($limit)
            ->get();
    }
}

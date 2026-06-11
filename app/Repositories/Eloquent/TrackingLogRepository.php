<?php

namespace App\Repositories\Eloquent;

use App\Models\TrackingLog;
use App\Repositories\Contracts\TrackingLogRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TrackingLogRepository implements TrackingLogRepositoryInterface
{
    public function create(array $data): object
    {
        return TrackingLog::create($data);
    }

    public function getLogsByOrder(int $orderId): Collection
    {
        return TrackingLog::where('order_id', $orderId)
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function getLatestLog(int $orderId): ?object
    {
        return TrackingLog::where('order_id', $orderId)
            ->latest('created_at')
            ->first();
    }
}

<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface TrackingLogRepositoryInterface
{
    public function create(array $data): object;

    public function getLogsByOrder(int $orderId): Collection;

    public function getLatestLog(int $orderId): ?object;
}

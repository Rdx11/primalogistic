<?php

namespace App\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface DeliveryRepositoryInterface
{
    public function paginate(int $perPage = 20): LengthAwarePaginator;

    public function findById(int $id): ?object;

    public function create(array $data): object;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;

    public function findByDriverId(int $driverId): Collection;

    public function findByOrderId(int $orderId): ?object;

    public function findActiveDeliveries(): Collection;

    public function findCompletedDeliveriesInDateRange(string $startDate, string $endDate): Collection;
}

<?php

namespace App\Repositories\Contracts;

use App\Enums\OrderStatus;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface OrderRepositoryInterface
{
    public function paginate(int $perPage = 20): LengthAwarePaginator;

    public function findById(int $id): ?object;

    public function findByTrackingCode(string $trackingCode): ?object;

    public function create(array $data): object;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;

    public function findByStatus(OrderStatus $status): Collection;

    public function findByDateRange(string $startDate, string $endDate): Collection;

    public function searchByCustomerName(string $customerName): Collection;

    public function getActiveOrders(): Collection;

    public function getOrdersWithDriver(): Collection;

    public function getRecent(int $limit = 10): Collection;
}

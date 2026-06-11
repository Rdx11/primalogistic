<?php

namespace App\Repositories\Contracts;

use App\Enums\VehicleStatus;
use App\Enums\VehicleType;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface VehicleRepositoryInterface
{
    public function paginate(int $perPage = 20): LengthAwarePaginator;

    public function findById(int $id): ?object;

    public function create(array $data): object;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;

    public function findByStatus(VehicleStatus $status): Collection;

    public function findByType(VehicleType $type): Collection;

    public function findAvailableVehicles(): Collection;

    public function findByRegistrationNumber(string $registrationNumber): ?object;

    public function updateStatus(int $id, VehicleStatus $status): bool;

    public function filterByMinimumCapacity(int $minimumCapacity): Collection;
}

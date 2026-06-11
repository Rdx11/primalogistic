<?php

namespace App\Repositories\Contracts;

use App\Enums\DriverStatus;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface DriverRepositoryInterface
{
    public function paginate(int $perPage = 20): LengthAwarePaginator;

    public function findById(int $id): ?object;

    public function create(array $data): object;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;

    public function findByStatus(DriverStatus $status): Collection;

    public function findAvailableDrivers(): Collection;

    public function findByLicenseNumber(string $licenseNumber): ?object;

    public function updateStatus(int $id, DriverStatus $status): bool;

    public function getDriversWithExpiredLicense(): Collection;
}

<?php

namespace App\Repositories\Eloquent;

use App\Enums\DriverStatus;
use App\Models\Driver;
use App\Repositories\Contracts\DriverRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class DriverRepository implements DriverRepositoryInterface
{
    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return Driver::with(['user', 'defaultVehicle'])
            ->latest()
            ->paginate($perPage);
    }

    public function findById(int $id): ?object
    {
        return Driver::with(['user', 'defaultVehicle'])->find($id);
    }

    public function create(array $data): object
    {
        return Driver::create($data);
    }

    public function update(int $id, array $data): bool
    {
        return Driver::where('id', $id)->update($data);
    }

    public function delete(int $id): bool
    {
        $driver = Driver::find($id);
        return $driver ? $driver->delete() : false;
    }

    public function findByStatus(DriverStatus $status): Collection
    {
        return Driver::whereHas('user', function ($query) use ($status) {
            $query->where('is_active', $status === DriverStatus::AVAILABLE);
        })->get();
    }

    public function findAvailableDrivers(): Collection
    {
        return Driver::active()
            ->available()
            ->with(['user', 'defaultVehicle'])
            ->get();
    }

    public function findByLicenseNumber(string $licenseNumber): ?object
    {
        return Driver::where('license_number', $licenseNumber)->first();
    }

    public function updateStatus(int $id, DriverStatus $status): bool
    {
        $driver = Driver::find($id);
        
        if (! $driver || ! $driver->user) {
            return false;
        }

        return $driver->user->update([
            'is_active' => $status === DriverStatus::AVAILABLE,
        ]);
    }

    public function getDriversWithExpiredLicense(): Collection
    {
        return Driver::whereNotNull('license_expiry')
            ->whereDate('license_expiry', '<=', now())
            ->with('user')
            ->get();
    }
}

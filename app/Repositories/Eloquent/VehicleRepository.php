<?php

namespace App\Repositories\Eloquent;

use App\Enums\VehicleStatus;
use App\Enums\VehicleType;
use App\Models\Vehicle;
use App\Repositories\Contracts\VehicleRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class VehicleRepository implements VehicleRepositoryInterface
{
    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return Vehicle::latest()->paginate($perPage);
    }

    public function findById(int $id): ?object
    {
        return Vehicle::find($id);
    }

    public function create(array $data): object
    {
        return Vehicle::create($data);
    }

    public function update(int $id, array $data): bool
    {
        return Vehicle::where('id', $id)->update($data);
    }

    public function delete(int $id): bool
    {
        $vehicle = Vehicle::find($id);
        return $vehicle ? $vehicle->delete() : false;
    }

    public function findByStatus(VehicleStatus $status): Collection
    {
        return Vehicle::where('status', $status)->get();
    }

    public function findByType(VehicleType $type): Collection
    {
        return Vehicle::where('type', $type)->get();
    }

    public function findAvailableVehicles(): Collection
    {
        return Vehicle::available()->get();
    }

    public function findByRegistrationNumber(string $registrationNumber): ?object
    {
        return Vehicle::where('plate_number', $registrationNumber)->first();
    }

    public function updateStatus(int $id, VehicleStatus $status): bool
    {
        return Vehicle::where('id', $id)->update(['status' => $status]);
    }

    public function filterByMinimumCapacity(int $minimumCapacity): Collection
    {
        return Vehicle::where('capacity_kg', '>=', $minimumCapacity)
            ->available()
            ->get();
    }
}

<?php

namespace App\Repositories\Eloquent;

use App\Enums\ServiceType;
use App\Models\Carrier;
use App\Repositories\Contracts\CarrierRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CarrierRepository implements CarrierRepositoryInterface
{
    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return Carrier::latest()->paginate($perPage);
    }

    public function findById(int $id): ?object
    {
        return Carrier::find($id);
    }

    public function create(array $data): object
    {
        return Carrier::create($data);
    }

    public function update(int $id, array $data): bool
    {
        return Carrier::where('id', $id)->update($data);
    }

    public function delete(int $id): bool
    {
        $carrier = Carrier::find($id);
        return $carrier ? $carrier->delete() : false;
    }

    public function findActive(): Collection
    {
        return Carrier::active()->get();
    }

    public function findByServiceType(ServiceType $type): Collection
    {
        return Carrier::byServiceType($type)->active()->get();
    }

    public function searchByName(string $name): Collection
    {
        return Carrier::where('name', 'like', "%{$name}%")
            ->orWhere('contact_person', 'like', "%{$name}%")
            ->get();
    }
}

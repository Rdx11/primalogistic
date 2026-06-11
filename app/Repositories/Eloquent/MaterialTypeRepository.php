<?php

namespace App\Repositories\Eloquent;

use App\Models\MaterialType;
use App\Repositories\Contracts\MaterialTypeRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class MaterialTypeRepository implements MaterialTypeRepositoryInterface
{
    public function getAll(): Collection
    {
        return MaterialType::select('id', 'name', 'description', 'unit')
            ->orderBy('name')
            ->get();
    }

    public function findById(int $id): ?object
    {
        return MaterialType::find($id);
    }

    public function create(array $data): object
    {
        return MaterialType::create($data);
    }

    public function update(int $id, array $data): bool
    {
        return MaterialType::where('id', $id)->update($data);
    }

    public function delete(int $id): bool
    {
        $materialType = MaterialType::find($id);
        return $materialType ? $materialType->delete() : false;
    }
}

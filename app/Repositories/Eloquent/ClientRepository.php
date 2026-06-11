<?php

namespace App\Repositories\Eloquent;

use App\Models\Client;
use App\Repositories\Contracts\ClientRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ClientRepository implements ClientRepositoryInterface
{
    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return Client::latest()->paginate($perPage);
    }

    public function findById(int $id): ?object
    {
        return Client::find($id);
    }

    public function create(array $data): object
    {
        return Client::create($data);
    }

    public function update(int $id, array $data): bool
    {
        return Client::where('id', $id)->update($data);
    }

    public function delete(int $id): bool
    {
        $client = Client::find($id);
        return $client ? $client->delete() : false;
    }

    public function findActive(): Collection
    {
        return Client::active()->get();
    }

    public function searchByName(string $name): Collection
    {
        return Client::where('company_name', 'like', "%{$name}%")
            ->orWhere('contact_person', 'like', "%{$name}%")
            ->get();
    }

    public function findByEmail(string $email): ?object
    {
        return Client::where('email', $email)->first();
    }

    public function getAll(): Collection
    {
        return Client::select('id', 'company_name', 'contact_person', 'email', 'phone')
            ->active()
            ->orderBy('company_name')
            ->get();
    }
}

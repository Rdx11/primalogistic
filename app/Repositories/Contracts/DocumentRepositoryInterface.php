<?php

namespace App\Repositories\Contracts;

use App\Enums\DocumentType;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface DocumentRepositoryInterface
{
    public function paginate(int $perPage = 20): LengthAwarePaginator;

    public function findById(int $id): ?object;

    public function create(array $data): object;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;

    public function findByType(DocumentType $type): Collection;

    public function findByOrderId(int $orderId): Collection;

    public function findByDocumentNumber(string $documentNumber): ?object;

    public function generateDocumentNumber(DocumentType $type): string;
}

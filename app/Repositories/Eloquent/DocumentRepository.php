<?php

namespace App\Repositories\Eloquent;

use App\Enums\DocumentType;
use App\Models\Document;
use App\Repositories\Contracts\DocumentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class DocumentRepository implements DocumentRepositoryInterface
{
    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return Document::with(['order', 'creator'])
            ->latest()
            ->paginate($perPage);
    }

    public function findById(int $id): ?object
    {
        return Document::with(['order', 'creator'])->find($id);
    }

    public function create(array $data): object
    {
        return Document::create($data);
    }

    public function update(int $id, array $data): bool
    {
        return Document::where('id', $id)->update($data);
    }

    public function delete(int $id): bool
    {
        $document = Document::find($id);
        return $document ? $document->delete() : false;
    }

    public function findByType(DocumentType $type): Collection
    {
        return Document::where('type', $type)->get();
    }

    public function findByOrderId(int $orderId): Collection
    {
        return Document::where('order_id', $orderId)->get();
    }

    public function findByDocumentNumber(string $documentNumber): ?object
    {
        return Document::where('document_number', $documentNumber)->first();
    }

    public function generateDocumentNumber(DocumentType $type): string
    {
        $prefix = $type->prefix();
        $year = now()->format('Y');
        $month = now()->format('m');

        $lastDocument = Document::where('type', $type)
            ->where('document_number', 'like', "{$prefix}/{$year}/{$month}/%")
            ->orderBy('document_number', 'desc')
            ->first();

        if ($lastDocument) {
            $lastNumber = (int) substr($lastDocument->document_number, -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return sprintf('%s/%s/%s/%04d', $prefix, $year, $month, $nextNumber);
    }
}

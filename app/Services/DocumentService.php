<?php

namespace App\Services;

use App\Enums\DocumentType;
use App\Events\DeliveryProofUploaded;
use App\Models\Document;
use App\Models\Order;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentService
{
    /**
     * Create document with file upload
     */
    public function createDocument(array $data, ?UploadedFile $file = null): Document
    {
        return DB::transaction(function () use ($data, $file) {
            // Generate document number if not provided
            if (empty($data['document_number'])) {
                $data['document_number'] = $this->generateDocumentNumber($data['type']);
            }

            // Handle file upload
            if ($file) {
                $data['file_path'] = $this->storeDocumentFile($file, $data['type'], $data['order_id']);
            }

            // Set creator
            $data['created_by'] = auth()->id();

            // Create document
            $document = Document::create($data);

            // If POD (Proof of Delivery), trigger event
            if ($document->type === DocumentType::POD) {
                event(new DeliveryProofUploaded($document));
            }

            return $document->fresh();
        });
    }

    /**
     * Update document with optional new file
     */
    public function updateDocument(Document $document, array $data, ?UploadedFile $file = null): bool
    {
        return DB::transaction(function () use ($document, $data, $file) {
            // Handle file upload - delete old file if new one uploaded
            if ($file) {
                // Delete old file
                if ($document->file_path && Storage::exists($document->file_path)) {
                    Storage::delete($document->file_path);
                }

                // Store new file
                $data['file_path'] = $this->storeDocumentFile(
                    $file,
                    $data['type'] ?? $document->type,
                    $data['order_id'] ?? $document->order_id
                );
            }

            return $document->update($data);
        });
    }

    /**
     * Delete document and its file
     */
    public function deleteDocument(Document $document): bool
    {
        return DB::transaction(function () use ($document) {
            // Delete file from storage
            if ($document->file_path && Storage::exists($document->file_path)) {
                Storage::delete($document->file_path);
            }

            return $document->delete();
        });
    }

    /**
     * Store document file to storage
     */
    protected function storeDocumentFile(UploadedFile $file, DocumentType|string $type, int $orderId): string
    {
        $typeValue = $type instanceof DocumentType ? $type->value : $type;
        
        // Generate unique filename
        $filename = sprintf(
            '%s_%s_%s.%s',
            $typeValue,
            $orderId,
            now()->format('YmdHis'),
            $file->getClientOriginalExtension()
        );

        // Store in documents/{type}/{year}/{month}/
        $path = sprintf(
            'documents/%s/%s/%s',
            $typeValue,
            now()->year,
            now()->format('m')
        );

        return $file->storeAs($path, $filename, 'public');
    }

    /**
     * Generate document number
     * Format: PREFIX-YYYYMM-XXXXXX (e.g., SJ-202406-A3K9RT)
     */
    protected function generateDocumentNumber(DocumentType|string $type): string
    {
        $typeEnum = $type instanceof DocumentType ? $type : DocumentType::from($type);
        $prefix = $typeEnum->prefix();

        do {
            $number = $prefix . '-' . now()->format('Ym') . '-' . strtoupper(Str::random(6));
        } while (Document::where('document_number', $number)->exists());

        return $number;
    }

    /**
     * Get document download URL
     */
    public function getDocumentUrl(Document $document): ?string
    {
        if (!$document->file_path) {
            return null;
        }

        if (!Storage::exists($document->file_path)) {
            return null;
        }

        return Storage::url($document->file_path);
    }

    /**
     * Check if order has required documents
     */
    public function hasRequiredDocuments(Order $order): bool
    {
        $requiredTypes = [
            DocumentType::SURAT_JALAN,
            DocumentType::INVOICE,
        ];

        foreach ($requiredTypes as $type) {
            if (!$order->documents()->where('type', $type)->exists()) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get missing documents for order
     */
    public function getMissingDocuments(Order $order): array
    {
        $requiredTypes = [
            DocumentType::SURAT_JALAN,
            DocumentType::INVOICE,
        ];

        $existingTypes = $order->documents()
            ->pluck('type')
            ->map(fn($type) => $type->value)
            ->toArray();

        return array_filter($requiredTypes, function ($type) use ($existingTypes) {
            return !in_array($type->value, $existingTypes);
        });
    }

    /**
     * Generate document statistics
     */
    public function getDocumentStatistics(array $filters = []): array
    {
        $query = Document::query();

        // Apply filters
        if (isset($filters['from_date'])) {
            $query->whereDate('created_at', '>=', $filters['from_date']);
        }

        if (isset($filters['to_date'])) {
            $query->whereDate('created_at', '<=', $filters['to_date']);
        }

        if (isset($filters['order_id'])) {
            $query->where('order_id', $filters['order_id']);
        }

        return [
            'total' => $query->count(),
            'surat_jalan' => (clone $query)->where('type', DocumentType::SURAT_JALAN)->count(),
            'invoice' => (clone $query)->where('type', DocumentType::INVOICE)->count(),
            'pod' => (clone $query)->where('type', DocumentType::POD)->count(),
            'without_file' => (clone $query)->whereNull('file_path')->count(),
        ];
    }
}

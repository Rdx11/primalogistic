<?php

namespace App\Filament\Resources\Documents\Pages;

use App\Filament\Resources\Documents\DocumentResource;
use App\Services\DocumentService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Storage;

class CreateDocument extends CreateRecord
{
    protected static string $resource = DocumentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Extract file upload if exists
        if (isset($data['file_path']) && is_array($data['file_path'])) {
            // Filament FileUpload returns array, get the first file
            $data['file_path'] = $data['file_path'][0] ?? null;
        }
        
        return $data;
    }

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        $documentService = app(DocumentService::class);
        
        // Get uploaded file if exists
        $file = null;
        if (isset($data['file_path'])) {
            $tempPath = $data['file_path'];
            if ($tempPath && Storage::disk('public')->exists($tempPath)) {
                // Move from temp to proper location via service
                $file = new \Illuminate\Http\UploadedFile(
                    Storage::disk('public')->path($tempPath),
                    basename($tempPath),
                    Storage::disk('public')->mimeType($tempPath),
                    null,
                    true
                );
            }
            // Remove file_path from data, service will handle it
            unset($data['file_path']);
        }
        
        return $documentService->createDocument($data, $file);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->getRecord()]);
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Dokumen berhasil dibuat';
    }
}

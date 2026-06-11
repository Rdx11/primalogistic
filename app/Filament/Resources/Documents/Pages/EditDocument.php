<?php

namespace App\Filament\Resources\Documents\Pages;

use App\Filament\Resources\Documents\DocumentResource;
use App\Services\DocumentService;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;

class EditDocument extends EditRecord
{
    protected static string $resource = DocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make()
                ->action(function () {
                    $documentService = app(DocumentService::class);
                    $documentService->deleteDocument($this->record);
                    
                    Notification::make()
                        ->success()
                        ->title('Dokumen berhasil dihapus')
                        ->send();
                    
                    return redirect($this->getResource()::getUrl('index'));
                }),
        ];
    }
    
    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Extract file upload if exists
        if (isset($data['file_path']) && is_array($data['file_path'])) {
            $data['file_path'] = $data['file_path'][0] ?? null;
        }
        
        return $data;
    }

    protected function handleRecordUpdate(\Illuminate\Database\Eloquent\Model $record, array $data): \Illuminate\Database\Eloquent\Model
    {
        $documentService = app(DocumentService::class);
        
        // Get uploaded file if exists
        $file = null;
        if (isset($data['file_path']) && $data['file_path'] !== $record->file_path) {
            $tempPath = $data['file_path'];
            if ($tempPath && Storage::disk('public')->exists($tempPath)) {
                $file = new \Illuminate\Http\UploadedFile(
                    Storage::disk('public')->path($tempPath),
                    basename($tempPath),
                    Storage::disk('public')->mimeType($tempPath),
                    null,
                    true
                );
            }
            unset($data['file_path']);
        } else {
            // No new file uploaded, keep existing
            unset($data['file_path']);
        }
        
        $documentService->updateDocument($record, $data, $file);
        
        return $record->fresh();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->getRecord()]);
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Dokumen berhasil diperbarui';
    }
}

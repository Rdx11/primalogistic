<?php

namespace App\Filament\Resources\Documents\Tables;

use App\Enums\DocumentType;
use App\Services\DocumentService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class DocumentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('document_number')
                    ->label('Nomor Dokumen')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Nomor dokumen berhasil disalin')
                    ->fontFamily('mono')
                    ->weight('semibold'),
                
                TextColumn::make('order.order_code')
                    ->label('Order')
                    ->searchable()
                    ->sortable()
                    ->fontFamily('mono')
                    ->url(fn($record) => $record->order 
                        ? route('filament.admin.resources.orders.view', ['record' => $record->order])
                        : null)
                    ->color('primary'),
                
                TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->sortable()
                    ->searchable(),
                
                IconColumn::make('has_file')
                    ->label('File')
                    ->boolean()
                    ->trueIcon('heroicon-m-document-check')
                    ->falseIcon('heroicon-m-document-minus')
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->state(fn($record) => $record->file_path !== null)
                    ->tooltip(fn($record) => $record->file_path ? 'File tersedia' : 'Belum ada file'),
                
                TextColumn::make('issued_at')
                    ->label('Tanggal Terbit')
                    ->date('d M Y')
                    ->sortable(),
                
                TextColumn::make('creator.name')
                    ->label('Dibuat Oleh')
                    ->default('-')
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('updated_at')
                    ->label('Diubah')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Tipe Dokumen')
                    ->options(DocumentType::class)
                    ->native(false)
                    ->multiple()
                    ->placeholder('Semua Tipe'),
                
                SelectFilter::make('has_file')
                    ->label('Status File')
                    ->options([
                        'with_file' => 'Dengan File',
                        'without_file' => 'Tanpa File',
                    ])
                    ->query(function ($query, $state) {
                        if ($state['value'] === 'with_file') {
                            return $query->whereNotNull('file_path');
                        } elseif ($state['value'] === 'without_file') {
                            return $query->whereNull('file_path');
                        }
                        return $query;
                    })
                    ->native(false),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                
                // Download Action
                Action::make('download')
                    ->label('Download')
                    ->icon('heroicon-m-arrow-down-tray')
                    ->color('success')
                    ->visible(fn($record) => $record->file_path !== null)
                    ->url(fn($record) => $record->file_path ? Storage::url($record->file_path) : null)
                    ->openUrlInNewTab(),
                
                // Delete Action (separate from bulk)
                Action::make('delete')
                    ->label('Hapus')
                    ->icon('heroicon-m-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Hapus Dokumen')
                    ->modalDescription('Apakah Anda yakin ingin menghapus dokumen ini? File akan dihapus permanen.')
                    ->modalSubmitActionLabel('Ya, Hapus')
                    ->action(function ($record) {
                        try {
                            $documentService = app(DocumentService::class);
                            $documentService->deleteDocument($record);
                            
                            Notification::make()
                                ->success()
                                ->title('Dokumen berhasil dihapus')
                                ->body("Dokumen {$record->document_number} telah dihapus")
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->danger()
                                ->title('Gagal menghapus dokumen')
                                ->body($e->getMessage())
                                ->send();
                        }
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->action(function ($records) {
                            $documentService = app(DocumentService::class);
                            foreach ($records as $record) {
                                $documentService->deleteDocument($record);
                            }
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Belum ada dokumen')
            ->emptyStateDescription('Dokumen yang dibuat akan muncul di sini.')
            ->emptyStateIcon('heroicon-o-document-text');
    }
}

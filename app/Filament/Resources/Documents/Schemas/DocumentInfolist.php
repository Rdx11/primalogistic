<?php

namespace App\Filament\Resources\Documents\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;

class DocumentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextEntry::make('order.order_code')
                    ->label('Kode Order')
                    ->fontFamily('mono')
                    ->weight('semibold')
                    ->copyable()
                    ->url(fn($record) => $record->order 
                        ? route('filament.admin.resources.orders.view', ['record' => $record->order])
                        : null)
                    ->color('primary'),
                
                TextEntry::make('type')
                    ->label('Tipe Dokumen')
                    ->badge(),
                
                TextEntry::make('document_number')
                    ->label('Nomor Dokumen')
                    ->fontFamily('mono')
                    ->weight('semibold')
                    ->copyable(),
                
                TextEntry::make('issued_at')
                    ->label('Tanggal Terbit')
                    ->date('d F Y'),
                
                IconEntry::make('has_file')
                    ->label('Status File')
                    ->boolean()
                    ->trueIcon('heroicon-m-document-check')
                    ->falseIcon('heroicon-m-document-minus')
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->state(fn($record) => $record->file_path !== null),
                
                TextEntry::make('file_info')
                    ->label('Informasi File')
                    ->state(function ($record) {
                        if (!$record->file_path) {
                            return 'Tidak ada file';
                        }
                        
                        if (!Storage::exists($record->file_path)) {
                            return 'File tidak ditemukan';
                        }
                        
                        $size = Storage::size($record->file_path);
                        $sizeInMB = round($size / 1024 / 1024, 2);
                        return $sizeInMB . ' MB';
                    })
                    ->icon(fn($record) => $record->file_path ? 'heroicon-m-document' : 'heroicon-m-x-circle')
                    ->color(fn($record) => $record->file_path ? 'success' : 'gray'),
                
                TextEntry::make('notes')
                    ->label('Catatan')
                    ->placeholder('Tidak ada catatan')
                    ->columnSpanFull(),
                
                TextEntry::make('file_download')
                    ->label('Download File')
                    ->state(fn($record) => $record->file_path && Storage::exists($record->file_path) ? 'Klik untuk download' : 'File tidak tersedia')
                    ->url(fn($record) => $record->file_path && Storage::exists($record->file_path) ? Storage::url($record->file_path) : null)
                    ->openUrlInNewTab()
                    ->icon('heroicon-m-arrow-down-tray')
                    ->color(fn($record) => $record->file_path && Storage::exists($record->file_path) ? 'primary' : 'gray')
                    ->visible(fn($record) => $record->file_path !== null)
                    ->columnSpanFull(),
                
                TextEntry::make('creator.name')
                    ->label('Dibuat Oleh')
                    ->icon('heroicon-m-user')
                    ->default('-'),
                
                TextEntry::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d F Y, H:i')
                    ->placeholder('-'),
                
                TextEntry::make('updated_at')
                    ->label('Diubah Pada')
                    ->dateTime('d F Y, H:i')
                    ->placeholder('-'),
            ]);
    }
}

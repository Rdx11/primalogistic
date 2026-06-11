<?php

namespace App\Filament\Resources\Documents\Schemas;

use App\Enums\DocumentType;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class DocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('order_id')
                    ->label('Order')
                    ->relationship('order', 'order_code')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->native(false)
                    ->helperText('Pilih order yang terkait dengan dokumen ini'),
                
                Select::make('type')
                    ->label('Tipe Dokumen')
                    ->options(DocumentType::class)
                    ->required()
                    ->native(false)
                    ->live()
                    ->helperText('Pilih jenis dokumen yang akan dibuat'),
                
                TextInput::make('document_number')
                    ->label('Nomor Dokumen')
                    ->maxLength(100)
                    ->unique(ignoreRecord: true)
                    ->placeholder('Akan digenerate otomatis jika kosong')
                    ->helperText('Biarkan kosong untuk generate otomatis'),
                
                DatePicker::make('issued_at')
                    ->label('Tanggal Terbit')
                    ->required()
                    ->native(false)
                    ->default(now())
                    ->maxDate(now()->addDays(7))
                    ->displayFormat('d/m/Y'),
                
                FileUpload::make('file_path')
                    ->label('File Dokumen')
                    ->disk('public')
                    ->directory('documents/temp')
                    ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'])
                    ->maxSize(5120) // 5MB
                    ->downloadable()
                    ->openable()
                    ->previewable(true)
                    ->helperText('Format: PDF, JPG, PNG. Maksimal 5MB')
                    ->columnSpanFull(),
                
                Textarea::make('notes')
                    ->label('Catatan')
                    ->rows(3)
                    ->maxLength(500)
                    ->placeholder('Catatan tambahan tentang dokumen ini (opsional)')
                    ->columnSpanFull(),
            ]);
    }
}

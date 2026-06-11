<?php

namespace App\Filament\Resources\MaterialTypes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MaterialTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Jenis Material')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->placeholder('Contoh: Pasir, Semen, Besi, dll')
                    ->helperText('Nama jenis material yang akan ditransportasikan')
                    ->columnSpan(1),

                TextInput::make('unit')
                    ->label('Satuan')
                    ->required()
                    ->maxLength(50)
                    ->placeholder('Contoh: Kg, Ton, M³, Pcs')
                    ->helperText('Satuan pengukuran material')
                    ->columnSpan(1),

                Toggle::make('is_active')
                    ->label('Status Aktif')
                    ->helperText('Nonaktifkan jika jenis material tidak lagi digunakan')
                    ->default(true)
                    ->inline(false)
                    ->columnSpan(1),
            ])
            ->columns(2);
    }
}

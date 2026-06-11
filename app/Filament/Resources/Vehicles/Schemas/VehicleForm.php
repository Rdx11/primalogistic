<?php

namespace App\Filament\Resources\Vehicles\Schemas;

use App\Enums\VehicleStatus;
use App\Enums\VehicleType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VehicleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('plate_number')
                    ->label('Nomor Plat')
                    ->required()
                    ->maxLength(20)
                    ->unique(ignoreRecord: true)
                    ->placeholder('B 1234 ABC')
                    ->helperText('Format: [Kode Area] [Nomor] [Huruf]')
                    ->regex('/^[A-Z]{1,2}\s?\d{1,4}\s?[A-Z]{1,3}$/')
                    ->mask('** 9999 ***')
                    ->autocapitalize('characters')
                    ->columnSpan(1),

                Select::make('type')
                    ->label('Jenis Kendaraan')
                    ->options(VehicleType::class)
                    ->required()
                    ->native(false)
                    ->helperText('Pilih jenis kendaraan')
                    ->columnSpan(1),

                TextInput::make('capacity_kg')
                    ->label('Kapasitas Angkut (Kg)')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(50000)
                    ->suffix('Kg')
                    ->placeholder('2000')
                    ->helperText('Kapasitas maksimal yang bisa diangkut')
                    ->columnSpan(1),

                Select::make('status')
                    ->label('Status')
                    ->options(VehicleStatus::class)
                    ->default(VehicleStatus::AVAILABLE->value)
                    ->required()
                    ->native(false)
                    ->helperText('Status ketersediaan kendaraan')
                    ->columnSpan(1),

                Textarea::make('notes')
                    ->label('Catatan')
                    ->rows(3)
                    ->maxLength(1000)
                    ->placeholder('Informasi tambahan tentang kendaraan (opsional)')
                    ->helperText('Misal: kondisi khusus, spesifikasi, dll')
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}

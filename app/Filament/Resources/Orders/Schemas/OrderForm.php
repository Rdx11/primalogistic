<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\OrderStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('client_id')
                    ->label('Klien')
                    ->relationship('client', 'company_name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->helperText('Pilih klien penerima pengiriman')
                    ->placeholder('Pilih klien...')
                    ->native(false)
                    ->columnSpan(1),
                
                Select::make('material_type_id')
                    ->label('Jenis Material')
                    ->relationship('materialType', 'name', fn($query) => $query->where('is_active', true))
                    ->searchable()
                    ->preload()
                    ->required()
                    ->helperText('Pilih jenis material yang dikirim')
                    ->placeholder('Pilih material...')
                    ->native(false)
                    ->columnSpan(1),

                Textarea::make('origin_address')
                    ->label('Alamat Asal')
                    ->required()
                    ->rows(3)
                    ->maxLength(500)
                    ->helperText('Alamat lengkap lokasi pengambilan')
                    ->placeholder('Contoh: Jl. Raya Bekasi No. 123, Bekasi Timur')
                    ->columnSpan(1),
                
                Textarea::make('destination_address')
                    ->label('Alamat Tujuan')
                    ->required()
                    ->rows(3)
                    ->maxLength(500)
                    ->helperText('Alamat lengkap lokasi pengiriman')
                    ->placeholder('Contoh: Jl. Sudirman No. 456, Jakarta Pusat')
                    ->columnSpan(1),

                TextInput::make('origin_lat')
                    ->label('Latitude Asal')
                    ->numeric()
                    ->step(0.00000001)
                    ->placeholder('-6.200000')
                    ->helperText('Opsional: koordinat GPS asal')
                    ->columnSpan(1),
                
                TextInput::make('origin_lng')
                    ->label('Longitude Asal')
                    ->numeric()
                    ->step(0.00000001)
                    ->placeholder('106.816666')
                    ->helperText('Opsional: koordinat GPS asal')
                    ->columnSpan(1),
                
                TextInput::make('destination_lat')
                    ->label('Latitude Tujuan')
                    ->numeric()
                    ->step(0.00000001)
                    ->placeholder('-6.200000')
                    ->helperText('Opsional: koordinat GPS tujuan')
                    ->columnSpan(1),
                
                TextInput::make('destination_lng')
                    ->label('Longitude Tujuan')
                    ->numeric()
                    ->step(0.00000001)
                    ->placeholder('106.816666')
                    ->helperText('Opsional: koordinat GPS tujuan')
                    ->columnSpan(1),

                TextInput::make('weight_kg')
                    ->label('Berat (Kg)')
                    ->required()
                    ->numeric()
                    ->minValue(0.1)
                    ->maxValue(50000)
                    ->suffix('Kg')
                    ->placeholder('2500')
                    ->helperText('Berat total material dalam kilogram')
                    ->columnSpan(1),

                DateTimePicker::make('scheduled_at')
                    ->label('Jadwal Pengiriman')
                    ->required()
                    ->native(false)
                    ->seconds(false)
                    ->displayFormat('d M Y, H:i')
                    ->helperText('Tanggal dan jam pengiriman dijadwalkan')
                    ->minDate(fn($get, ?string $operation) => $operation === 'create' ? now() : null)
                    ->columnSpan(1),
                
                Select::make('status')
                    ->label('Status')
                    ->options(OrderStatus::class)
                    ->default(OrderStatus::PENDING->value)
                    ->required()
                    ->native(false)
                    ->helperText('Status saat ini dari order')
                    ->visible(fn(?string $operation) => $operation === 'edit')
                    ->columnSpan(1),

                Textarea::make('notes')
                    ->label('Catatan')
                    ->rows(4)
                    ->maxLength(1000)
                    ->placeholder('Contoh: Harap bongkar di gudang belakang, hubungi Pak Budi 0812-xxxx-xxxx')
                    ->helperText('Informasi tambahan untuk driver atau tim operasional')
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}


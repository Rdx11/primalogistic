<?php

namespace App\Filament\Resources\Carriers\Schemas;

use App\Enums\ServiceType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CarrierForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Carrier')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->placeholder('PT Transporter Indonesia')
                    ->helperText('Nama resmi perusahaan carrier')
                    ->columnSpan(1),

                Select::make('service_type')
                    ->label('Jenis Layanan')
                    ->options(ServiceType::class)
                    ->required()
                    ->helperText('Jenis transportasi yang disediakan')
                    ->native(false)
                    ->columnSpan(1),

                TextInput::make('contact_person')
                    ->label('Contact Person')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Nama lengkap PIC')
                    ->helperText('Nama orang yang dapat dihubungi')
                    ->columnSpan(1),

                TextInput::make('phone')
                    ->label('Nomor Telepon')
                    ->tel()
                    ->required()
                    ->maxLength(20)
                    ->placeholder('08xx-xxxx-xxxx')
                    ->helperText('Nomor telepon aktif')
                    ->regex('/^([0-9\s\-\+\(\)]*)$/')
                    ->columnSpan(1),

                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->maxLength(255)
                    ->placeholder('email@carrier.com')
                    ->helperText('Email untuk korespondensi (opsional)')
                    ->columnSpan(1),

                Toggle::make('is_active')
                    ->label('Status Aktif')
                    ->helperText('Nonaktifkan jika carrier tidak lagi bekerja sama')
                    ->default(true)
                    ->inline(false)
                    ->columnSpan(1),

                Textarea::make('address')
                    ->label('Alamat Lengkap')
                    ->rows(3)
                    ->maxLength(1000)
                    ->placeholder('Alamat kantor carrier (opsional)')
                    ->helperText('Alamat lengkap termasuk kota')
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}

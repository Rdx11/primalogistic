<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('company_name')
                    ->label('Nama Perusahaan')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->placeholder('PT Contoh Perusahaan')
                    ->helperText('Nama resmi perusahaan klien')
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
                    ->helperText('Nomor telepon aktif klien')
                    ->regex('/^([0-9\s\-\+\(\)]*)$/')
                    ->columnSpan(1),

                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->maxLength(255)
                    ->placeholder('email@perusahaan.com')
                    ->helperText('Email untuk korespondensi (opsional)')
                    ->columnSpan(1),

                Textarea::make('address')
                    ->label('Alamat Lengkap')
                    ->required()
                    ->rows(3)
                    ->maxLength(1000)
                    ->placeholder('Alamat lengkap termasuk kota dan kode pos')
                    ->helperText('Alamat untuk pengiriman dokumen atau barang')
                    ->columnSpanFull(),

                Textarea::make('notes')
                    ->label('Catatan')
                    ->rows(3)
                    ->maxLength(2000)
                    ->placeholder('Catatan tambahan tentang klien (opsional)')
                    ->helperText('Informasi penting lainnya')
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->label('Status Aktif')
                    ->helperText('Nonaktifkan jika klien sudah tidak bekerja sama')
                    ->default(true)
                    ->inline(false)
                    ->columnSpan(1),
            ])
            ->columns(2);
    }
}

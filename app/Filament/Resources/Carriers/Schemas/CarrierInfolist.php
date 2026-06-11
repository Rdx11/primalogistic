<?php

namespace App\Filament\Resources\Carriers\Schemas;

use App\Models\Carrier;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CarrierInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Carrier')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('name')
                                    ->label('Nama Carrier')
                                    ->weight('semibold')
                                    ->size('lg')
                                    ->copyable()
                                    ->icon('heroicon-m-building-office'),

                                IconEntry::make('is_active')
                                    ->label('Status')
                                    ->boolean()
                                    ->trueIcon('heroicon-o-check-circle')
                                    ->falseIcon('heroicon-o-x-circle')
                                    ->trueColor('success')
                                    ->falseColor('danger'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextEntry::make('service_type')
                                    ->label('Jenis Layanan')
                                    ->badge(),

                                TextEntry::make('contact_person')
                                    ->label('Contact Person')
                                    ->icon('heroicon-m-user'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextEntry::make('phone')
                                    ->label('Telepon')
                                    ->icon('heroicon-m-phone')
                                    ->copyable(),

                                TextEntry::make('email')
                                    ->label('Email')
                                    ->icon('heroicon-m-envelope')
                                    ->copyable()
                                    ->placeholder('—'),
                            ]),

                        TextEntry::make('address')
                            ->label('Alamat')
                            ->icon('heroicon-m-map-pin')
                            ->placeholder('—')
                            ->columnSpanFull(),
                    ])
                    ->columns(1),

                Section::make('Informasi Sistem')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('created_at')
                                    ->label('Dibuat')
                                    ->dateTime('d M Y, H:i')
                                    ->icon('heroicon-m-calendar'),

                                TextEntry::make('updated_at')
                                    ->label('Diperbarui')
                                    ->dateTime('d M Y, H:i')
                                    ->icon('heroicon-m-clock'),

                                TextEntry::make('deleted_at')
                                    ->label('Dihapus')
                                    ->dateTime('d M Y, H:i')
                                    ->icon('heroicon-m-trash')
                                    ->visible(fn (Carrier $record): bool => $record->trashed()),
                            ]),
                    ])
                    ->collapsible(),
            ]);
    }
}

<?php

namespace App\Filament\Resources\Clients\Schemas;

use App\Models\Client;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ClientInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Klien')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('company_name')
                                    ->label('Nama Perusahaan')
                                    ->weight('semibold')
                                    ->size('lg')
                                    ->copyable()
                                    ->icon('heroicon-m-building-office-2'),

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
                                TextEntry::make('contact_person')
                                    ->label('Contact Person')
                                    ->icon('heroicon-m-user'),

                                TextEntry::make('phone')
                                    ->label('Telepon')
                                    ->icon('heroicon-m-phone')
                                    ->copyable(),
                            ]),

                        TextEntry::make('email')
                            ->label('Email')
                            ->icon('heroicon-m-envelope')
                            ->copyable()
                            ->placeholder('—'),

                        TextEntry::make('address')
                            ->label('Alamat')
                            ->icon('heroicon-m-map-pin')
                            ->columnSpanFull(),

                        TextEntry::make('notes')
                            ->label('Catatan')
                            ->placeholder('Tidak ada catatan')
                            ->columnSpanFull(),
                    ])
                    ->columns(1),

                Section::make('Statistik')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('orders_count')
                                    ->label('Total Order')
                                    ->state(fn (Client $record) => $record->orders()->count())
                                    ->badge()
                                    ->color('primary')
                                    ->icon('heroicon-m-shopping-cart'),

                                TextEntry::make('active_orders_count')
                                    ->label('Order Aktif')
                                    ->state(fn (Client $record) => $record->orders()
                                        ->whereNotIn('status', ['delivered', 'cancelled'])
                                        ->count())
                                    ->badge()
                                    ->color('warning')
                                    ->icon('heroicon-m-truck'),

                                TextEntry::make('completed_orders_count')
                                    ->label('Order Selesai')
                                    ->state(fn (Client $record) => $record->orders()
                                        ->where('status', 'delivered')
                                        ->count())
                                    ->badge()
                                    ->color('success')
                                    ->icon('heroicon-m-check-circle'),
                            ]),
                    ]),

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
                                    ->visible(fn (Client $record): bool => $record->trashed()),
                            ]),
                    ])
                    ->collapsible(),
            ]);
    }
}

<?php

namespace App\Filament\Resources\Vehicles\Schemas;

use App\Models\Vehicle;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VehicleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kendaraan')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('plate_number')
                                    ->label('Nomor Plat')
                                    ->weight('semibold')
                                    ->size('lg')
                                    ->copyable()
                                    ->icon('heroicon-m-identification'),

                                TextEntry::make('status')
                                    ->label('Status')
                                    ->badge(),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextEntry::make('type')
                                    ->label('Jenis Kendaraan')
                                    ->badge(),

                                TextEntry::make('capacity_kg')
                                    ->label('Kapasitas Angkut')
                                    ->numeric(decimalPlaces: 0)
                                    ->suffix(' Kg')
                                    ->icon('heroicon-m-scale')
                                    ->weight('semibold'),
                            ]),

                        TextEntry::make('notes')
                            ->label('Catatan')
                            ->placeholder('Tidak ada catatan')
                            ->columnSpanFull(),
                    ])
                    ->columns(1),

                Section::make('Statistik Penggunaan')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('total_orders')
                                    ->label('Total Order')
                                    ->state(fn (Vehicle $record) => $record->orderAssignments()->count())
                                    ->badge()
                                    ->color('primary')
                                    ->icon('heroicon-m-shopping-cart'),

                                TextEntry::make('completed_orders')
                                    ->label('Order Selesai')
                                    ->state(fn (Vehicle $record) => $record->orderAssignments()
                                        ->whereHas('order', fn($q) => $q->where('status', 'delivered'))
                                        ->count())
                                    ->badge()
                                    ->color('success')
                                    ->icon('heroicon-m-check-circle'),

                                TextEntry::make('default_drivers')
                                    ->label('Driver Default')
                                    ->state(fn (Vehicle $record) => $record->drivers()->count())
                                    ->badge()
                                    ->color('gray')
                                    ->icon('heroicon-m-user'),
                            ]),
                    ]),

                Section::make('Driver yang Menggunakan')
                    ->schema([
                        TextEntry::make('drivers.user.name')
                            ->label('Driver')
                            ->listWithLineBreaks()
                            ->placeholder('Belum ada driver yang menggunakan kendaraan ini')
                            ->icon('heroicon-m-users'),
                    ])
                    ->collapsible()
                    ->collapsed()
                    ->visible(fn (Vehicle $record) => $record->drivers()->count() > 0),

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
                                    ->visible(fn (Vehicle $record): bool => $record->trashed()),
                            ]),
                    ])
                    ->collapsible(),
            ]);
    }
}

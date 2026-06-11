<?php

namespace App\Filament\Resources\Drivers\Schemas;

use App\Models\Driver;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DriverInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Driver')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('user.name')
                                    ->label('Nama Driver')
                                    ->weight('semibold')
                                    ->size('lg')
                                    ->icon('heroicon-m-user'),

                                IconEntry::make('user.is_active')
                                    ->label('Status Aktif')
                                    ->boolean()
                                    ->trueIcon('heroicon-o-check-circle')
                                    ->falseIcon('heroicon-o-x-circle')
                                    ->trueColor('success')
                                    ->falseColor('danger'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextEntry::make('user.email')
                                    ->label('Email')
                                    ->icon('heroicon-m-envelope')
                                    ->copyable(),

                                TextEntry::make('user.phone')
                                    ->label('Telepon')
                                    ->icon('heroicon-m-phone')
                                    ->copyable()
                                    ->placeholder('—'),
                            ]),
                    ])
                    ->columns(1),

                Section::make('Dokumen & Kendaraan')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('license_number')
                                    ->label('Nomor SIM')
                                    ->icon('heroicon-m-identification')
                                    ->copyable(),

                                TextEntry::make('license_expiry')
                                    ->label('Kadaluarsa SIM')
                                    ->date('d M Y')
                                    ->color(fn (Driver $record) => $record->license_expired ? 'danger' : 'success')
                                    ->icon(fn (Driver $record) => $record->license_expired ? 'heroicon-m-x-circle' : 'heroicon-m-check-circle')
                                    ->badge()
                                    ->formatStateUsing(fn (Driver $record, $state) => 
                                        $state->format('d M Y') . ($record->license_expired ? ' (Kadaluarsa)' : ' (Berlaku)')
                                    ),
                            ]),

                        TextEntry::make('defaultVehicle.plate_number')
                            ->label('Kendaraan Default')
                            ->icon('heroicon-m-truck')
                            ->placeholder('Belum ditentukan')
                            ->badge()
                            ->color('gray'),
                    ])
                    ->columns(1),

                Section::make('Statistik')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('total_orders')
                                    ->label('Total Order')
                                    ->state(fn (Driver $record) => $record->orderAssignments()->count())
                                    ->badge()
                                    ->color('primary')
                                    ->icon('heroicon-m-shopping-cart'),

                                TextEntry::make('completed_orders')
                                    ->label('Order Selesai')
                                    ->state(fn (Driver $record) => $record->orderAssignments()
                                        ->whereHas('order', fn($q) => $q->where('status', 'delivered'))
                                        ->count())
                                    ->badge()
                                    ->color('success')
                                    ->icon('heroicon-m-check-circle'),

                                TextEntry::make('active_order')
                                    ->label('Order Aktif')
                                    ->state(fn (Driver $record) => $record->activeAssignment?->order_id ? 'Sedang Bertugas' : 'Tersedia')
                                    ->badge()
                                    ->color(fn (Driver $record) => $record->activeAssignment?->order_id ? 'warning' : 'success')
                                    ->icon(fn (Driver $record) => $record->activeAssignment?->order_id ? 'heroicon-m-truck' : 'heroicon-m-check-badge'),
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
                                    ->visible(fn (Driver $record): bool => $record->trashed()),
                            ]),
                    ])
                    ->collapsible(),
            ]);
    }
}

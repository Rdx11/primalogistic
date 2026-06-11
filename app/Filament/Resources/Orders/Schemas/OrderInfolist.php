<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Order')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('order_code')
                                    ->label('Kode Order')
                                    ->copyable()
                                    ->copyMessage('Kode order berhasil disalin')
                                    ->icon('heroicon-m-hashtag')
                                    ->fontFamily('mono')
                                    ->weight('bold')
                                    ->size('lg'),
                                
                                TextEntry::make('status')
                                    ->label('Status')
                                    ->badge(),
                                
                                TextEntry::make('is_overdue')
                                    ->label('Status Keterlambatan')
                                    ->badge()
                                    ->formatStateUsing(fn($state) => $state ? 'Terlambat' : 'Sesuai Jadwal')
                                    ->color(fn($state) => $state ? 'danger' : 'success')
                                    ->icon(fn($state) => $state ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-check-circle'),
                            ]),

                        Grid::make(3)
                            ->schema([
                                Group::make([
                                    TextEntry::make('client.company_name')
                                        ->label('Klien')
                                        ->icon('heroicon-m-building-office-2'),
                                    TextEntry::make('client.contact_person')
                                        ->label('')
                                        ->formatStateUsing(fn($state) => $state ? "CP: {$state}" : '-')
                                        ->size('sm')
                                        ->color('gray'),
                                ]),
                                
                                TextEntry::make('materialType.name')
                                    ->label('Jenis Material')
                                    ->icon('heroicon-m-cube')
                                    ->badge()
                                    ->color('gray'),
                                
                                TextEntry::make('weight_kg')
                                    ->label('Berat')
                                    ->icon('heroicon-m-scale')
                                    ->numeric(decimalPlaces: 2)
                                    ->suffix(' Kg'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextEntry::make('scheduled_at')
                                    ->label('Jadwal Pengiriman')
                                    ->icon('heroicon-m-calendar')
                                    ->dateTime('d M Y, H:i WIB'),
                                
                                TextEntry::make('delivered_at')
                                    ->label('Tanggal Terkirim')
                                    ->icon('heroicon-m-check-circle')
                                    ->dateTime('d M Y, H:i WIB')
                                    ->placeholder('Belum terkirim'),
                            ]),
                    ]),

                Section::make('Alamat Pengiriman')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Group::make([
                                    TextEntry::make('origin_address')
                                        ->label('Alamat Asal')
                                        ->icon('heroicon-m-map-pin')
                                        ->columnSpanFull(),
                                    
                                    Grid::make(2)
                                        ->schema([
                                            TextEntry::make('origin_lat')
                                                ->label('Latitude')
                                                ->placeholder('Tidak ada koordinat')
                                                ->fontFamily('mono'),
                                            
                                            TextEntry::make('origin_lng')
                                                ->label('Longitude')
                                                ->placeholder('Tidak ada koordinat')
                                                ->fontFamily('mono'),
                                        ])
                                        ->visible(fn($record) => $record->origin_lat || $record->origin_lng),
                                ]),

                                Group::make([
                                    TextEntry::make('destination_address')
                                        ->label('Alamat Tujuan')
                                        ->icon('heroicon-m-map-pin')
                                        ->columnSpanFull(),
                                    
                                    Grid::make(2)
                                        ->schema([
                                            TextEntry::make('destination_lat')
                                                ->label('Latitude')
                                                ->placeholder('Tidak ada koordinat')
                                                ->fontFamily('mono'),
                                            
                                            TextEntry::make('destination_lng')
                                                ->label('Longitude')
                                                ->placeholder('Tidak ada koordinat')
                                                ->fontFamily('mono'),
                                        ])
                                        ->visible(fn($record) => $record->destination_lat || $record->destination_lng),
                                ]),
                            ]),
                    ]),

                Section::make('Penugasan Driver & Kendaraan')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Group::make([
                                    TextEntry::make('activeAssignment.driver.user.name')
                                        ->label('Driver')
                                        ->icon('heroicon-m-user')
                                        ->placeholder('Belum ditugaskan'),
                                    TextEntry::make('activeAssignment.assigned_at')
                                        ->label('')
                                        ->formatStateUsing(fn($state) => $state ? 'Ditugaskan: ' . $state->format('d M Y, H:i') : null)
                                        ->size('sm')
                                        ->color('gray')
                                        ->visible(fn($record) => $record->activeAssignment),
                                ]),
                                
                                Group::make([
                                    TextEntry::make('activeAssignment.vehicle.plate_number')
                                        ->label('Kendaraan')
                                        ->icon('heroicon-m-truck')
                                        ->placeholder('Belum ditugaskan')
                                        ->fontFamily('mono'),
                                    TextEntry::make('activeAssignment.vehicle.type')
                                        ->label('')
                                        ->formatStateUsing(fn($state, $record) => $record->activeAssignment && $record->activeAssignment->vehicle
                                            ? $state->label() . ' - ' . number_format($record->activeAssignment->vehicle->capacity_kg, 0, ',', '.') . ' kg'
                                            : null
                                        )
                                        ->size('sm')
                                        ->color('gray')
                                        ->visible(fn($record) => $record->activeAssignment),
                                ]),
                            ]),
                        
                        TextEntry::make('activeAssignment.notes')
                            ->label('Catatan Assignment')
                            ->placeholder('Tidak ada catatan')
                            ->columnSpanFull()
                            ->visible(fn($record) => $record->activeAssignment?->notes),
                    ])
                    ->collapsed()
                    ->visible(fn($record) => $record->activeAssignment),

                Section::make('Timeline Status')
                    ->schema([
                        RepeatableEntry::make('trackingLogs')
                            ->label('')
                            ->schema([
                                TextEntry::make('status')
                                    ->label('Status')
                                    ->badge()
                                    ->formatStateUsing(fn($state) => $state->label()),
                                
                                TextEntry::make('created_at')
                                    ->label('Waktu')
                                    ->dateTime('d M Y, H:i WIB')
                                    ->icon('heroicon-m-clock'),
                                
                                TextEntry::make('notes')
                                    ->label('Catatan')
                                    ->placeholder('Tidak ada catatan')
                                    ->columnSpanFull(),
                                
                                TextEntry::make('logger.name')
                                    ->label('Dicatat oleh')
                                    ->icon('heroicon-m-user'),
                            ])
                            ->columns(2)
                            ->contained(false),
                    ])
                    ->collapsible()
                    ->collapsed(fn($record) => $record->trackingLogs->count() > 3),

                Section::make('Dokumen Terkait')
                    ->schema([
                        RepeatableEntry::make('documents')
                            ->label('')
                            ->schema([
                                TextEntry::make('type')
                                    ->label('Jenis Dokumen')
                                    ->badge()
                                    ->formatStateUsing(fn($state) => $state->label()),
                                
                                TextEntry::make('document_number')
                                    ->label('Nomor Dokumen')
                                    ->icon('heroicon-m-document-text')
                                    ->fontFamily('mono')
                                    ->copyable(),
                                
                                TextEntry::make('file_path')
                                    ->label('File')
                                    ->formatStateUsing(fn($state) => $state ? 'Lihat File' : 'Tidak ada file')
                                    ->url(fn($record) => $record->file_path ? asset('storage/' . $record->file_path) : null)
                                    ->openUrlInNewTab()
                                    ->icon('heroicon-m-arrow-down-tray'),
                            ])
                            ->columns(3)
                            ->contained(false),
                    ])
                    ->collapsed()
                    ->visible(fn($record) => $record->documents->count() > 0),

                Section::make('Catatan Tambahan')
                    ->schema([
                        TextEntry::make('notes')
                            ->label('')
                            ->placeholder('Tidak ada catatan')
                            ->columnSpanFull(),
                    ])
                    ->collapsed()
                    ->visible(fn($record) => $record->notes),

                Section::make('Informasi Sistem')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('creator.name')
                                    ->label('Dibuat Oleh')
                                    ->icon('heroicon-m-user'),
                                
                                TextEntry::make('created_at')
                                    ->label('Tanggal Dibuat')
                                    ->icon('heroicon-m-clock')
                                    ->dateTime('d M Y, H:i WIB'),
                                
                                TextEntry::make('updated_at')
                                    ->label('Terakhir Diubah')
                                    ->icon('heroicon-m-clock')
                                    ->dateTime('d M Y, H:i WIB'),
                            ]),
                    ])
                    ->collapsed(),
            ]);
    }
}

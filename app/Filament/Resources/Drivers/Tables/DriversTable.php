<?php

namespace App\Filament\Resources\Drivers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DriversTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Nama Driver')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->icon('heroicon-m-user')
                    ->formatStateUsing(fn ($record) => $record->user->name . ($record->user->email ? "\n" . $record->user->email : ''))
                    ->wrap(),

                TextColumn::make('user.phone')
                    ->label('Telepon')
                    ->searchable()
                    ->icon('heroicon-m-phone')
                    ->copyable()
                    ->placeholder('—'),

                TextColumn::make('license_number')
                    ->label('Nomor SIM')
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-m-identification'),

                TextColumn::make('license_expiry')
                    ->label('Exp SIM')
                    ->date('d M Y')
                    ->sortable()
                    ->color(fn ($record) => $record->license_expired ? 'danger' : 'success')
                    ->icon(fn ($record) => $record->license_expired ? 'heroicon-m-x-circle' : 'heroicon-m-check-circle')
                    ->tooltip(fn ($record) => $record->license_expired ? 'SIM sudah kadaluarsa!' : 'SIM masih berlaku'),

                TextColumn::make('defaultVehicle.plate_number')
                    ->label('Kendaraan Default')
                    ->searchable()
                    ->icon('heroicon-m-truck')
                    ->placeholder('Belum ditentukan')
                    ->toggleable(),

                IconColumn::make('user.is_active')
                    ->label('Status Aktif')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),

                TextColumn::make('orderAssignments_count')
                    ->label('Total Order')
                    ->counts('orderAssignments')
                    ->badge()
                    ->color('primary')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('deleted_at')
                    ->label('Dihapus')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('user.is_active')
                    ->label('Status Aktif')
                    ->options([
                        '1' => 'Aktif',
                        '0' => 'Tidak Aktif',
                    ])
                    ->placeholder('Semua Status'),

                Filter::make('license_expired')
                    ->label('SIM Kadaluarsa')
                    ->query(fn (Builder $query): Builder => 
                        $query->whereDate('license_expiry', '<', now())
                    )
                    ->toggle(),

                Filter::make('license_expiring_soon')
                    ->label('SIM Akan Kadaluarsa (30 hari)')
                    ->query(fn (Builder $query): Builder => 
                        $query->whereDate('license_expiry', '>', now())
                            ->whereDate('license_expiry', '<=', now()->addDays(30))
                    )
                    ->toggle(),

                Filter::make('has_default_vehicle')
                    ->label('Punya Kendaraan Default')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('default_vehicle_id'))
                    ->toggle(),

                TrashedFilter::make()
                    ->label('Status Hapus'),
            ])
            ->filtersLayout(FiltersLayout::AboveContentCollapsible)
            ->recordActions([
                ViewAction::make()
                    ->label('Lihat'),
                EditAction::make()
                    ->label('Edit'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Hapus'),
                    ForceDeleteBulkAction::make()
                        ->label('Hapus Permanen'),
                    RestoreBulkAction::make()
                        ->label('Pulihkan'),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Belum ada driver')
            ->emptyStateDescription('Klik tombol "Buat Driver Baru" untuk menambahkan driver')
            ->emptyStateIcon('heroicon-o-user-circle');
    }
}

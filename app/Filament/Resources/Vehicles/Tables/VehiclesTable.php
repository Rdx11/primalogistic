<?php

namespace App\Filament\Resources\Vehicles\Tables;

use App\Enums\VehicleStatus;
use App\Enums\VehicleType;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class VehiclesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('plate_number')
                    ->label('Nomor Plat')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->icon('heroicon-m-identification')
                    ->copyable()
                    ->copyMessage('Nomor plat disalin'),

                TextColumn::make('type')
                    ->label('Jenis')
                    ->badge()
                    ->sortable(),

                TextColumn::make('capacity_kg')
                    ->label('Kapasitas')
                    ->numeric(decimalPlaces: 0)
                    ->suffix(' Kg')
                    ->sortable()
                    ->alignEnd(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),

                TextColumn::make('drivers_count')
                    ->label('Driver Default')
                    ->counts('drivers')
                    ->badge()
                    ->color('gray')
                    ->icon('heroicon-m-user')
                    ->toggleable(),

                TextColumn::make('orderAssignments_count')
                    ->label('Total Order')
                    ->counts('orderAssignments')
                    ->badge()
                    ->color('primary')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('notes')
                    ->label('Catatan')
                    ->limit(30)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 30) {
                            return null;
                        }
                        return $state;
                    })
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),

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
                SelectFilter::make('type')
                    ->label('Jenis Kendaraan')
                    ->options(VehicleType::class)
                    ->placeholder('Semua Jenis'),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options(VehicleStatus::class)
                    ->placeholder('Semua Status'),

                Filter::make('available')
                    ->label('Hanya Tersedia')
                    ->query(fn (Builder $query): Builder => 
                        $query->where('status', VehicleStatus::AVAILABLE)
                    )
                    ->toggle(),

                Filter::make('high_capacity')
                    ->label('Kapasitas Tinggi (>5000 Kg)')
                    ->query(fn (Builder $query): Builder => 
                        $query->where('capacity_kg', '>', 5000)
                    )
                    ->toggle(),

                Filter::make('has_driver')
                    ->label('Punya Driver Default')
                    ->query(fn (Builder $query): Builder => $query->has('drivers'))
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
            ->defaultSort('plate_number', 'asc')
            ->emptyStateHeading('Belum ada kendaraan')
            ->emptyStateDescription('Klik tombol "Buat Kendaraan Baru" untuk menambahkan kendaraan')
            ->emptyStateIcon('heroicon-o-truck');
    }
}

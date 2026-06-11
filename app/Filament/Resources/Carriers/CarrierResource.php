<?php

namespace App\Filament\Resources\Carriers;

use App\Filament\Resources\Carriers\Pages\CreateCarrier;
use App\Filament\Resources\Carriers\Pages\EditCarrier;
use App\Filament\Resources\Carriers\Pages\ListCarriers;
use App\Filament\Resources\Carriers\Pages\ViewCarrier;
use App\Filament\Resources\Carriers\Schemas\CarrierForm;
use App\Filament\Resources\Carriers\Schemas\CarrierInfolist;
use App\Filament\Resources\Carriers\Tables\CarriersTable;
use App\Models\Carrier;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CarrierResource extends Resource
{
    protected static ?string $model = Carrier::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTruck;

    protected static ?string $recordTitleAttribute = 'name';
    
    protected static ?int $navigationSort = 2;
    
    protected static ?string $navigationLabel = 'Carrier';
    
    protected static ?string $modelLabel = 'Carrier';
    
    protected static ?string $pluralModelLabel = 'Carriers';

    public static function form(Schema $schema): Schema
    {
        return CarrierForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CarrierInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CarriersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    
    public static function getNavigationGroup(): ?string
    {
        return 'Master Data';
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCarriers::route('/'),
            'create' => CreateCarrier::route('/create'),
            'view' => ViewCarrier::route('/{record}'),
            'edit' => EditCarrier::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function canViewAny(): bool
    {
        $user = auth()->user();
        return $user && $user->can('viewAny', Carrier::class);
    }

    public static function canCreate(): bool
    {
        $user = auth()->user();
        return $user && $user->can('create', Carrier::class);
    }

    public static function canEdit($record): bool
    {
        $user = auth()->user();
        return $user && $user->can('update', $record);
    }

    public static function canDelete($record): bool
    {
        $user = auth()->user();
        return $user && $user->can('delete', $record);
    }
}

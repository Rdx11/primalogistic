<?php

namespace App\Filament\Resources\MaterialTypes;

use App\Filament\Resources\MaterialTypes\Pages\CreateMaterialType;
use App\Filament\Resources\MaterialTypes\Pages\EditMaterialType;
use App\Filament\Resources\MaterialTypes\Pages\ListMaterialTypes;
use App\Filament\Resources\MaterialTypes\Schemas\MaterialTypeForm;
use App\Filament\Resources\MaterialTypes\Tables\MaterialTypesTable;
use App\Models\MaterialType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MaterialTypeResource extends Resource
{
    protected static ?string $model = MaterialType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCube;
    
    
    protected static ?int $navigationSort = 3;
    
    protected static ?string $navigationLabel = 'Jenis Material';
    
    protected static ?string $modelLabel = 'Jenis Material';
    
    protected static ?string $pluralModelLabel = 'Jenis Material';
    
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return MaterialTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MaterialTypesTable::configure($table);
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
            'index' => ListMaterialTypes::route('/'),
            'create' => CreateMaterialType::route('/create'),
            'edit' => EditMaterialType::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        $user = auth()->user();
        return $user && $user->can('viewAny', MaterialType::class);
    }

    public static function canCreate(): bool
    {
        $user = auth()->user();
        return $user && $user->can('create', MaterialType::class);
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

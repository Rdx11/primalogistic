<?php

namespace App\Filament\Resources\Documents;

use App\Filament\Resources\Documents\Pages\CreateDocument;
use App\Filament\Resources\Documents\Pages\EditDocument;
use App\Filament\Resources\Documents\Pages\ListDocuments;
use App\Filament\Resources\Documents\Pages\ViewDocument;
use App\Filament\Resources\Documents\Schemas\DocumentForm;
use App\Filament\Resources\Documents\Schemas\DocumentInfolist;
use App\Filament\Resources\Documents\Tables\DocumentsTable;
use App\Models\Document;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DocumentResource extends Resource
{
    protected static ?string $model = Document::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;
    
    
    protected static ?int $navigationSort = 4;
    
    protected static ?string $navigationLabel = 'Dokumen';
    
    protected static ?string $modelLabel = 'Dokumen';
    
    protected static ?string $pluralModelLabel = 'Dokumen';

    public static function form(Schema $schema): Schema
    {
        return DocumentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return DocumentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DocumentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    
    public static function getNavigationGroup(): ?string
    {
        return 'Operasional';
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDocuments::route('/'),
            'create' => CreateDocument::route('/create'),
            'view' => ViewDocument::route('/{record}'),
            'edit' => EditDocument::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with([
                'order:id,order_code',
                'creator:id,name',
            ]);
    }

    public static function canViewAny(): bool
    {
        $user = auth()->user();
        return $user && $user->can('viewAny', Document::class);
    }

    public static function canCreate(): bool
    {
        $user = auth()->user();
        return $user && $user->can('create', Document::class);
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

<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Database\Eloquent\Builder;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Kembali')
                ->url(static::getResource()::getUrl('index'))
                ->icon('heroicon-o-arrow-left')
                ->color('gray'),
            EditAction::make(),
        ];
    }

    protected function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with([
                'client:id,company_name,contact_person',
                'materialType:id,name',
                'creator:id,name',
                'activeAssignment',
                'activeAssignment.driver.user:id,name',
                'activeAssignment.vehicle:id,plate_number,type,capacity_kg',
                'activeAssignment.assignedBy:id,name',
                'trackingLogs',
                'trackingLogs.logger:id,name',
                'documents:id,order_id,type,document_number,file_path',
            ]);
    }
}


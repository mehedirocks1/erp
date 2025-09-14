<?php

namespace App\Filament\Resources\Warehouses\Pages;

use App\Filament\Resources\Warehouses\WarehouseResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWarehouses extends ListRecords
{
    protected static string $resource = WarehouseResource::class;

    /** উপরের শুধু একটাই Create বাটন থাকবে এবং মোডালে খুলবে */
    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('New Warehouse')
                ->modalHeading('New Warehouse')
                ->modalWidth('lg')
                ->form(WarehouseResource::formFields()),
        ];
    }
}

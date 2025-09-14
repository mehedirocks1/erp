<?php

namespace App\Filament\Resources\Others\Pages;

use App\Filament\Resources\Others\OthersResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOthers extends ListRecords
{
    protected static string $resource = OthersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

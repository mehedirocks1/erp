<?php

namespace App\Filament\Resources\FinishGoods\Pages;

use App\Filament\Resources\FinishGoods\FinishGoodsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFinishGoods extends ListRecords
{
    protected static string $resource = FinishGoodsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

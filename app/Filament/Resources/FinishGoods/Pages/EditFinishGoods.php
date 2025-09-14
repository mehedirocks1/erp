<?php

namespace App\Filament\Resources\FinishGoods\Pages;

use App\Filament\Resources\FinishGoods\FinishGoodsResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditFinishGoods extends EditRecord
{
    protected static string $resource = FinishGoodsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

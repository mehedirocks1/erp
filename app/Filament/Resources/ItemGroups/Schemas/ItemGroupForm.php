<?php

namespace App\Filament\Resources\ItemGroups\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ItemGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('parent_id')
                    ->numeric(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}

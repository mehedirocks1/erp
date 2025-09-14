<?php

namespace App\Filament\Resources\Items\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('type')
                    ->options(['raw' => 'Raw', 'packaging' => 'Packaging', 'finished' => 'Finished', 'other' => 'Other'])
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('code')
                    ->required(),
                TextInput::make('unit')
                    ->required()
                    ->default('KG'),
                TextInput::make('pack_capacity')
                    ->numeric(),
                TextInput::make('pack_name'),
                TextInput::make('pack_ratio')
                    ->numeric(),
                TextInput::make('bulk_pack_name'),
                TextInput::make('bulk_pack_unit'),
                TextInput::make('bulk_pack_ratio')
                    ->numeric(),
                TextInput::make('trade_price')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('avg_price')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('retail_price')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('reorder_label')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('stock_avg_price')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->required(),
                TextInput::make('group_id')
                    ->numeric(),
            ]);
    }
}

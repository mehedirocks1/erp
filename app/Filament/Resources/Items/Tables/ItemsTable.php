<?php

namespace App\Filament\Resources\Items\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('type')
                    ->badge(),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('code')
                    ->searchable(),
                TextColumn::make('unit')
                    ->searchable(),
                TextColumn::make('pack_capacity')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('pack_name')
                    ->searchable(),
                TextColumn::make('pack_ratio')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('bulk_pack_name')
                    ->searchable(),
                TextColumn::make('bulk_pack_unit')
                    ->searchable(),
                TextColumn::make('bulk_pack_ratio')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('trade_price')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('avg_price')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('retail_price')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('reorder_label')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('stock_avg_price')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->boolean(),
                TextColumn::make('group_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}

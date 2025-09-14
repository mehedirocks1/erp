<?php

namespace App\Filament\Resources\Warehouses;

use App\Filament\Resources\Warehouses\Pages\ListWarehouses;
use App\Models\Warehouse;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Actions;

class WarehouseResource extends Resource
{
    protected static ?string $model = Warehouse::class;

    protected static \UnitEnum|\BackedEnum|string|null $navigationGroup = 'Master Information';
    protected static \BackedEnum|string|null $navigationIcon  = 'heroicon-o-home-modern';
    protected static ?string $navigationLabel = 'Warehouse';
    protected static ?int $navigationSort = 60;

    /** ফর্ম কম্পোনেন্টগুলো এক জায়গায় রাখলাম—এটাই মোডালে ব্যবহার হবে */
    public static function formFields(): array
    {
        return [
            Forms\Components\TextInput::make('name')
                ->label('Warehouse Name')
                ->required()
                ->unique(ignoreRecord: true),

            Forms\Components\TextInput::make('code')
                ->label('Warehouse Code')
                ->required()
                ->unique(ignoreRecord: true),

            Forms\Components\Toggle::make('is_active')
                ->label('Warehouse Status')
                ->default(true),
        ];
    }

    /** পেজ-বেইজড ফর্ম (যদি কখনো পেজ ব্যবহার করো) */
    public static function form(Schema $schema): Schema
    {
        return $schema->schema(static::formFields())->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Warehouse Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('code')
                    ->label('Warehouse Code')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Warehouse Status')
                    ->boolean(),
            ])
            ->actions([
                // ✅ Edit এখন মোডালে খুলবে
                Actions\EditAction::make()
                    ->label('Edit')
                    ->modalHeading('Edit Warehouse')
                    ->modalWidth('lg')
                    ->form(static::formFields()),

                Actions\DeleteAction::make(),
            ])
            // ⚠️ এখানে আর headerActions দেব না—পেজে একটাই Create রাখব,
            // না হলে "New Warehouse" দুইটা হয়ে যায়।
            ->bulkActions([
                Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            // ✅ শুধু লিস্ট পেজ—Create/Edit রুট বাদ দিয়েছি, কারণ আমরা মোডাল ব্যবহার করছি
            'index' => ListWarehouses::route('/'),
        ];
    }
}

<?php

namespace App\Filament\Resources\RawMaterials;

use App\Filament\Resources\RawMaterials\Pages\CreateRawMaterial;
use App\Filament\Resources\RawMaterials\Pages\EditRawMaterial;
use App\Filament\Resources\RawMaterials\Pages\ListRawMaterials;
use App\Models\Item;
use App\Models\ItemGroup;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class RawMaterialResource extends Resource
{
    public const TYPE = 'raw';
    protected static ?string $model = Item::class;

    protected static \UnitEnum|\BackedEnum|string|null $navigationGroup = 'Master Information';
    protected static \BackedEnum|string|null $navigationIcon  = 'heroicon-o-queue-list';
    protected static ?string $navigationLabel = 'Raw Material';
    protected static ?int $navigationSort = 4;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('type', static::TYPE);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\Hidden::make('type')->default(static::TYPE),
            Forms\Components\TextInput::make('name')->required()->label('Item Name'),
            Forms\Components\TextInput::make('code')->required()->unique(ignoreRecord: true)->label('Item Code'),
            Forms\Components\TextInput::make('unit')->required()->default('KG')->label('Unit'),
            Forms\Components\Select::make('group_id')->label('Group')
                ->relationship('group','name')->searchable()->preload()
                ->createOptionForm([
                    Forms\Components\TextInput::make('name')->required()->label('Group Name'),
                    Forms\Components\Toggle::make('is_active')->default(true)->label('Active'),
                ]),
            Forms\Components\TextInput::make('trade_price')->numeric()->default(0),
            Forms\Components\TextInput::make('avg_price')->numeric()->default(0),
            Forms\Components\TextInput::make('retail_price')->numeric()->default(0),
            Forms\Components\Toggle::make('is_active')->default(true)->label('Status'),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Item Name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('code')->label('Item Code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('unit')->label('Unit'),
                Tables\Columns\TextColumn::make('type')->label('Type')->formatStateUsing(fn()=>'Raw Material'),
                Tables\Columns\TextColumn::make('group.name')->label('Group')->toggleable(),
                Tables\Columns\TextColumn::make('trade_price')->numeric(2)->label('Trade Price'),
                Tables\Columns\TextColumn::make('avg_price')->numeric(2)->label('Avg. Price'),
                Tables\Columns\TextColumn::make('retail_price')->numeric(2)->label('Retail Price'),
                Tables\Columns\IconColumn::make('is_active')->boolean()->label('Status'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('group_id')->label('Group')
                    ->options(ItemGroup::orderBy('name')->pluck('name','id')->toArray()),
                Tables\Filters\TernaryFilter::make('is_active')->label('Status')
                    ->trueLabel('Active')->falseLabel('Inactive'),
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->headerActions([
                \Filament\Actions\CreateAction::make()->label('New Item'),
            ])
            ->bulkActions([
                \Filament\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListRawMaterials::route('/'),
            'create' => CreateRawMaterial::route('/create'),
            'edit'   => EditRawMaterial::route('/{record}/edit'),
        ];
    }
}

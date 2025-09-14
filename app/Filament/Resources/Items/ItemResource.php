<?php

namespace App\Filament\Resources\Items;

use App\Filament\Resources\Items\Pages\CreateItem;
use App\Filament\Resources\Items\Pages\EditItem;
use App\Filament\Resources\Items\Pages\ListItems;
use App\Models\Item;
use App\Models\ItemGroup;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;

class ItemResource extends Resource
{
    protected static ?string $model = Item::class;

    protected static \UnitEnum|\BackedEnum|string|null $navigationGroup = 'Master Information';
    protected static \BackedEnum|string|null $navigationIcon  = 'heroicon-o-cube';
    protected static ?string $navigationLabel = 'All Items';
    protected static ?int $navigationSort = 19;

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\Select::make('type')->label('Type')->options([
                'raw'=>'Raw Material','packaging'=>'Packaging','finished'=>'Finish Goods','other'=>'Others',
            ])->required(),

            Forms\Components\TextInput::make('name')->label('Item Name')->required(),
            Forms\Components\TextInput::make('code')->label('Item Code')->required()->unique(ignoreRecord: true),
            Forms\Components\TextInput::make('unit')->label('Unit')->default('KG')->required(),

            Forms\Components\Select::make('group_id')
                ->label('Group')->relationship('group','name')->searchable()->preload()
                ->createOptionForm([
                    Forms\Components\TextInput::make('name')->required()->label('Group Name'),
                    Forms\Components\Toggle::make('is_active')->label('Active')->default(true),
                ]),

            Forms\Components\TextInput::make('trade_price')->numeric()->default(0),
            Forms\Components\TextInput::make('avg_price')->numeric()->default(0),
            Forms\Components\TextInput::make('retail_price')->numeric()->default(0),

            Forms\Components\TextInput::make('pack_capacity')->numeric()->nullable(),
            Forms\Components\TextInput::make('pack_name')->nullable(),
            Forms\Components\TextInput::make('pack_ratio')->numeric()->nullable(),
            Forms\Components\TextInput::make('bulk_pack_name')->nullable(),
            Forms\Components\TextInput::make('bulk_pack_unit')->nullable(),
            Forms\Components\TextInput::make('bulk_pack_ratio')->numeric()->nullable(),

            Forms\Components\Toggle::make('is_active')->label('Status')->default(true),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Item Name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('code')->label('Item Code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('unit')->label('Unit'),
                Tables\Columns\TextColumn::make('type')->label('Type')->formatStateUsing(fn($v)=>[
                    'raw'=>'Raw Material','packaging'=>'Packaging','finished'=>'Finish Goods','other'=>'Others'
                ][$v] ?? strtoupper((string)$v)),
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
            'index'  => ListItems::route('/'),
            'create' => CreateItem::route('/create'),
            'edit'   => EditItem::route('/{record}/edit'),
        ];
    }
}

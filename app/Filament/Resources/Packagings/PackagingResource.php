<?php

namespace App\Filament\Resources\Packagings;

use App\Filament\Resources\Packagings\Pages\CreatePackaging;
use App\Filament\Resources\Packagings\Pages\EditPackaging;
use App\Filament\Resources\Packagings\Pages\ListPackagings;
use App\Models\Item;
use App\Models\ItemGroup;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PackagingResource extends Resource
{
    public const TYPE = 'packaging';

    protected static ?string $model = Item::class;

    protected static \UnitEnum|\BackedEnum|string|null $navigationGroup = 'Master Information';
    protected static \BackedEnum|string|null $navigationIcon  = 'heroicon-o-archive-box';
    protected static ?string $navigationLabel = 'Packaging';
    protected static ?int $navigationSort = 3;
    protected static ?string $recordTitleAttribute = 'name';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('type', static::TYPE);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\Hidden::make('type')->default(static::TYPE),

            Forms\Components\TextInput::make('name')->label('Item Name')->required()->maxLength(190),
            Forms\Components\TextInput::make('code')->label('Item Code')->required()->unique(ignoreRecord: true),
            Forms\Components\TextInput::make('unit')->label('Unit')->default('PIC')->required(),

            Forms\Components\Select::make('group_id')->label('Group')
                ->relationship('group', 'name')->searchable()->preload()
                ->createOptionForm([
                    Forms\Components\TextInput::make('name')->label('Group Name')->required(),
                    Forms\Components\Toggle::make('is_active')->label('Active')->default(true),
                ]),

            Forms\Components\TextInput::make('trade_price')->label('Trade Price')->numeric()->default(0),
            Forms\Components\TextInput::make('avg_price')->label('Avg. Price')->numeric()->default(0),
            Forms\Components\TextInput::make('retail_price')->label('Retail Price')->numeric()->default(0),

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
                Tables\Columns\TextColumn::make('group.name')->label('Group')->toggleable()->sortable(),
                Tables\Columns\TextColumn::make('trade_price')->label('Trade Price')->numeric(2),
                Tables\Columns\TextColumn::make('avg_price')->label('Avg. Price')->numeric(2),
                Tables\Columns\TextColumn::make('retail_price')->label('Retail Price')->numeric(2),
                Tables\Columns\IconColumn::make('is_active')->label('Status')->boolean(),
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
            'index'  => ListPackagings::route('/'),
            'create' => CreatePackaging::route('/create'),
            'edit'   => EditPackaging::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources\ItemGroups;

use App\Filament\Resources\ItemGroups\Pages\CreateItemGroup;
use App\Filament\Resources\ItemGroups\Pages\EditItemGroup;
use App\Filament\Resources\ItemGroups\Pages\ListItemGroups;
use App\Models\ItemGroup;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class ItemGroupResource extends Resource
{
    protected static ?string $model = ItemGroup::class;

    // সাইডবারে গ্রুপিং/অর্ডার/লেবেল/আইকন
    protected static \UnitEnum|\BackedEnum|string|null $navigationGroup = 'Master Information';
    protected static \BackedEnum|string|null $navigationIcon  = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Item Group';
    protected static ?int $navigationSort = 1;

    // v4: Schema signature
    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('name')
                ->label('Group Name')
                ->required()
                ->unique(ignoreRecord: true),

            Forms\Components\Select::make('parent_id')
                ->label('Parent')
                ->relationship('parent', 'name')
                ->searchable()
                ->preload()
                // নিজের রেকর্ডকে Parent হিসেবে সিলেক্ট হওয়া আটকাতে অপশন কাস্টমাইজ
                ->options(function (?ItemGroup $record) {
                    $q = ItemGroup::query()->orderBy('name');
                    if ($record?->id) {
                        $q->whereKeyNot($record->id);
                    }
                    return $q->pluck('name', 'id');
                })
                // Inline create (ফর্ম থেকেই নতুন Parent add করা যাবে)
                ->createOptionForm([
                    Forms\Components\TextInput::make('name')
                        ->label('Group Name')
                        ->required()
                        ->unique(table: ItemGroup::class, column: 'name'),
                    Forms\Components\Toggle::make('is_active')
                        ->label('Active')
                        ->default(true),
                ]),

            Forms\Components\Toggle::make('is_active')
                ->label('Active')
                ->default(true),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Group Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('parent.name')
                    ->label('Parent Name')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean(),
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->headerActions([
                \Filament\Actions\CreateAction::make()->label('New Item Group'),
            ])
            ->bulkActions([
                \Filament\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListItemGroups::route('/'),
            'create' => CreateItemGroup::route('/create'),
            'edit'   => EditItemGroup::route('/{record}/edit'),
        ];
    }
}

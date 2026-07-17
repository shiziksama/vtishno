<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CollectionResource\Pages\CreateCollection;
use App\Filament\Resources\CollectionResource\Pages\EditCollection;
use App\Filament\Resources\CollectionResource\Pages\ListCollections;
use App\Models\Collection;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CollectionResource extends Resource
{
    protected static ?string $model = Collection::class;

    protected static ?string $navigationLabel = 'Collections';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Toggle::make('is_published')->label('Published'),
            Toggle::make('is_featured')->label('Featured'),
            TextInput::make('position')->numeric()->default(0),
            FileUpload::make('image_path')->disk('public')->directory('collections')->image(),
            Repeater::make('translations')->relationship()->default([['locale' => 'en'], ['locale' => 'uk']])->minItems(2)->schema([
                Select::make('locale')->options(config('shop.locales'))->required()->disableOptionsWhenSelectedInSiblingRepeaterItems(),
                TextInput::make('name')->required()->maxLength(255),
                TextInput::make('slug')->required()->maxLength(255),
                Textarea::make('description')->rows(3)->columnSpanFull(),
                TextInput::make('seo_title')->maxLength(255),
                Textarea::make('seo_description')->rows(2),
            ])->columns(2)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->state(fn (Collection $record) => $record->localized('name'))->searchable(query: fn ($query, $search) => $query->whereHas('translations', fn ($query) => $query->where('name', 'like', "%{$search}%"))),
            IconColumn::make('is_published')->boolean(),
            IconColumn::make('is_featured')->boolean(),
            TextColumn::make('products_count')->counts('products')->label('Products'),
        ])->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCollections::route('/'),
            'create' => CreateCollection::route('/create'),
            'edit' => EditCollection::route('/{record}/edit'),
        ];
    }
}

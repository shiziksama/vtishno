<?php

namespace App\Filament\Resources;

use App\Filament\Forms\LocalizedTabs;
use App\Filament\Resources\TagResource\Pages\CreateTag;
use App\Filament\Resources\TagResource\Pages\EditTag;
use App\Filament\Resources\TagResource\Pages\ListTags;
use App\Models\Tag;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TagResource extends Resource
{
    protected static ?string $model = Tag::class;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Toggle::make('is_published')->label('Published'),
            TextInput::make('position')->numeric()->minValue(0)->default(0),
            LocalizedTabs::make(fn (string $locale): array => [
                TextInput::make('name')->required()->maxLength(255),
                TextInput::make('slug')->required()->maxLength(255),
                Textarea::make('description')->rows(3)->columnSpanFull(),
                TextInput::make('seo_title')->maxLength(255),
                Textarea::make('seo_description')->rows(2),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')
                ->state(fn (Tag $record) => $record->localized('name'))
                ->searchable(query: fn ($query, $search) => $query->whereHas('translations', fn ($query) => $query->where('name', 'like', "%{$search}%"))),
            IconColumn::make('is_published')->boolean(),
            TextColumn::make('products_count')->counts('products')->label('Products'),
            TextColumn::make('position')->sortable(),
        ])->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTags::route('/'),
            'create' => CreateTag::route('/create'),
            'edit' => EditTag::route('/{record}/edit'),
        ];
    }
}

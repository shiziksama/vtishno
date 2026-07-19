<?php

namespace App\Filament\Resources;

use App\Filament\Forms\LocalizedTabs;
use App\Filament\Resources\ProductResource\Pages\CreateProduct;
use App\Filament\Resources\ProductResource\Pages\EditProduct;
use App\Filament\Resources\ProductResource\Pages\ListProducts;
use App\Models\Product;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('sku')->required()->maxLength(100)->unique(ignoreRecord: true),
            Select::make('collection_id')->relationship('collection', 'id')->getOptionLabelFromRecordUsing(fn ($record) => $record->localized('name'))->searchable()->preload(),
            Select::make('tags')->relationship('tags', 'id')->multiple()->getOptionLabelFromRecordUsing(fn ($record) => $record->localized('name'))->searchable()->preload(),
            TextInput::make('price')->required()->integer()->minValue(0),
            TextInput::make('stock_quantity')->required()->numeric()->minValue(0)->default(0),
            TextInput::make('position')->numeric()->default(0),
            Toggle::make('is_published')->label('Published'),
            Toggle::make('is_featured')->label('Featured'),
            LocalizedTabs::make(fn (string $locale): array => [
                TextInput::make('name')->required()->maxLength(255),
                TextInput::make('slug')->required()->maxLength(255),
                Textarea::make('short_description')->rows(3)->columnSpanFull(),
                RichEditor::make('description')->columnSpanFull(),
                TextInput::make('seo_title')->maxLength(255),
                Textarea::make('seo_description')->rows(2),
            ]),
            Repeater::make('images')->relationship()->orderColumn('position')->reorderable()->schema([
                FileUpload::make('path')->disk('public')->directory('products')->image()->required()->columnSpanFull(),
                TextInput::make('alt_en')->label('Alt text EN'),
                TextInput::make('alt_uk')->label('Alt text UK'),
                Toggle::make('is_primary')->label('Main image'),
            ])->columns(2)->grid(['md' => 2, 'xl' => 3])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('sku')->searchable(),
            TextColumn::make('name')->state(fn (Product $record) => $record->localized('name'))->searchable(query: fn ($query, $search) => $query->whereHas('translations', fn ($query) => $query->where('name', 'like', "%{$search}%"))),
            TextColumn::make('price')->formatStateUsing(fn ($state) => '$'.number_format($state / 100, 2)),
            TextColumn::make('stock_quantity')->label('Stock')->sortable(),
            IconColumn::make('is_published')->boolean(),
            IconColumn::make('is_featured')->boolean(),
        ])->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}

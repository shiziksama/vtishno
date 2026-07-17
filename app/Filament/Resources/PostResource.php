<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages\CreatePost;
use App\Filament\Resources\PostResource\Pages\EditPost;
use App\Filament\Resources\PostResource\Pages\ListPosts;
use App\Models\Post;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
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

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('cover_path')->disk('public')->directory('posts')->image(),
            DateTimePicker::make('published_at'), Toggle::make('is_published'), Toggle::make('is_featured'),
            Repeater::make('translations')->relationship()->default([['locale' => 'en'], ['locale' => 'uk']])->minItems(2)->schema([
                Select::make('locale')->options(config('shop.locales'))->required()->disableOptionsWhenSelectedInSiblingRepeaterItems(),
                TextInput::make('title')->required(), TextInput::make('slug')->required(),
                Textarea::make('excerpt')->rows(3)->columnSpanFull(), RichEditor::make('content')->columnSpanFull(),
                TextInput::make('seo_title'), Textarea::make('seo_description')->rows(2),
            ])->columns(2)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->state(fn (Post $record) => $record->localized('title')),
            TextColumn::make('published_at')->dateTime()->sortable(), IconColumn::make('is_published')->boolean(), IconColumn::make('is_featured')->boolean(),
        ])->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
        ];
    }
}

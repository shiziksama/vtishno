<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingResource\Pages\CreateSetting;
use App\Filament\Resources\SettingResource\Pages\EditSetting;
use App\Filament\Resources\SettingResource\Pages\ListSettings;
use App\Models\Setting;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static ?string $navigationLabel = 'Settings';

    protected static ?string $modelLabel = 'settings';

    protected static ?string $pluralModelLabel = 'settings';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('value')
                ->label('Home banner image')
                ->helperText('The whole banner links to the shop catalog. No text is displayed over the image.')
                ->disk('public')
                ->directory('home')
                ->image()
                ->imageEditor()
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('value')->label('Home banner')->disk('public'),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function canCreate(): bool
    {
        return ! Setting::query()->where('key', Setting::HOME_HERO_IMAGE)->exists();
    }

    public static function canDelete(mixed $record): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('key', Setting::HOME_HERO_IMAGE);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSettings::route('/'),
            'create' => CreateSetting::route('/create'),
            'edit' => EditSetting::route('/{record}/edit'),
        ];
    }
}

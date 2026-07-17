<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ShippingZoneResource\Pages\CreateShippingZone;
use App\Filament\Resources\ShippingZoneResource\Pages\EditShippingZone;
use App\Filament\Resources\ShippingZoneResource\Pages\ListShippingZones;
use App\Models\ShippingZone;
use App\Support\Countries;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ShippingZoneResource extends Resource
{
    protected static ?string $model = ShippingZone::class;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255),
            TextInput::make('rate_per_item_usd_cents')->label('Rate per item, USD')->required()->numeric()->minValue(0)
                ->formatStateUsing(fn ($state) => $state === null ? null : $state / 100)
                ->dehydrateStateUsing(fn ($state) => (int) round(((float) $state) * 100)),
            Toggle::make('is_enabled')->default(true), Toggle::make('is_ukraine'), Toggle::make('is_fallback'),
            Repeater::make('countries')->relationship()->schema([
                Select::make('country_code')->label('Country')->options(fn () => Countries::options('en'))->searchable()->required(),
            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->searchable(),
            TextColumn::make('rate_per_item_usd_cents')->label('Per item')->formatStateUsing(fn ($state) => '$'.number_format($state / 100, 2)),
            TextColumn::make('countries_count')->counts('countries')->label('Countries'),
            IconColumn::make('is_ukraine')->boolean(), IconColumn::make('is_fallback')->boolean(), IconColumn::make('is_enabled')->boolean(),
        ])->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListShippingZones::route('/'),
            'create' => CreateShippingZone::route('/create'),
            'edit' => EditShippingZone::route('/{record}/edit'),
        ];
    }
}

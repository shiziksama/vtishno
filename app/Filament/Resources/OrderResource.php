<?php

namespace App\Filament\Resources;

use App\Enums\OrderStatus;
use App\Filament\Resources\OrderResource\Pages\EditOrder;
use App\Filament\Resources\OrderResource\Pages\ListOrders;
use App\Models\Order;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('number')->disabled(),
            Select::make('status')->options(OrderStatus::options())->required()->disabled(fn (?Order $record) => $record?->status === OrderStatus::Cancelled),
            TextInput::make('first_name')->disabled(), TextInput::make('last_name')->disabled(),
            TextInput::make('email')->disabled(), TextInput::make('phone')->disabled(),
            TextInput::make('country_code')->disabled(), TextInput::make('city')->disabled(),
            TextInput::make('region')->disabled(), TextInput::make('postal_code')->disabled(),
            Textarea::make('address_line')->disabled(), TextInput::make('nova_poshta_location')->disabled(),
            TextInput::make('shipping_zone_name')->disabled(),
            TextInput::make('subtotal_usd_cents')->label('Subtotal, cents')->disabled(),
            TextInput::make('shipping_usd_cents')->label('Shipping, cents')->disabled(),
            TextInput::make('total_usd_cents')->label('Total, cents')->disabled(),
            Textarea::make('customer_comment')->disabled()->columnSpanFull(),
            Repeater::make('items')->relationship()->disabled()->schema([
                TextInput::make('sku'), TextInput::make('name'), TextInput::make('quantity'),
                TextInput::make('unit_price_usd_cents')->label('Unit price, cents'),
                TextInput::make('line_total_usd_cents')->label('Line total, cents'),
            ])->columns(5)->columnSpanFull(),
            TextInput::make('tracking_number')->maxLength(255),
            Textarea::make('internal_note')->rows(4)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')->columns([
            TextColumn::make('number')->searchable(),
            TextColumn::make('customer_name')->label('Customer')->searchable(['first_name', 'last_name']),
            TextColumn::make('status')->badge()->formatStateUsing(fn (OrderStatus $state) => $state->label()),
            TextColumn::make('total_usd_cents')->label('Total')->formatStateUsing(fn ($state) => '$'.number_format($state / 100, 2)),
            TextColumn::make('created_at')->dateTime()->sortable(),
        ])->recordActions([EditAction::make()]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'edit' => EditOrder::route('/{record}/edit'),
        ];
    }
}

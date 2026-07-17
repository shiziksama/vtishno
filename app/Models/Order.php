<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['status' => OrderStatus::class, 'stock_returned_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(function (self $order): void {
            $order->number ??= 'VT-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        });

        static::updated(function (self $order): void {
            if ($order->status !== OrderStatus::Cancelled || $order->stock_returned_at) {
                return;
            }

            $order->loadMissing('items.product');
            foreach ($order->items as $item) {
                $item->product?->increment('stock_quantity', $item->quantity);
            }

            $order->forceFill(['stock_returned_at' => now()])->saveQuietly();
        });
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getCustomerNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }
}

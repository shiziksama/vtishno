<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['rate_from_usd' => 'decimal:8', 'is_enabled' => 'boolean'];
    }

    public function scopeEnabled(Builder $query): Builder
    {
        return $query->where('is_enabled', true)->orderBy('position');
    }

    protected static function booted(): void
    {
        static::saving(function (self $currency): void {
            $currency->code = strtoupper($currency->code);
            if ($currency->code === 'USD') {
                $currency->rate_from_usd = 1;
                $currency->is_enabled = true;
            }
        });
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShippingZone extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['is_ukraine' => 'boolean', 'is_fallback' => 'boolean', 'is_enabled' => 'boolean'];
    }

    public function countries(): HasMany
    {
        return $this->hasMany(ShippingZoneCountry::class);
    }

    public static function forCountry(string $countryCode): ?self
    {
        return self::query()->where('is_enabled', true)
            ->whereHas('countries', fn ($query) => $query->where('country_code', strtoupper($countryCode)))
            ->first()
            ?? self::query()->where('is_enabled', true)->where('is_fallback', true)->first();
    }

    protected static function booted(): void
    {
        static::saved(function (self $zone): void {
            if ($zone->is_fallback) {
                self::query()->whereKeyNot($zone->id)->update(['is_fallback' => false]);
            }
            if ($zone->is_ukraine) {
                self::query()->whereKeyNot($zone->id)->update(['is_ukraine' => false]);
            }
        });
    }
}

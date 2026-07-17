<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['is_primary' => 'boolean'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function alt(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $this->{'alt_'.$locale} ?: $this->alt_en ?: $this->alt_uk;
    }

    protected static function booted(): void
    {
        static::saved(function (self $image): void {
            if ($image->is_primary) {
                self::query()->where('product_id', $image->product_id)->whereKeyNot($image->id)->update(['is_primary' => false]);
            }
        });
    }
}

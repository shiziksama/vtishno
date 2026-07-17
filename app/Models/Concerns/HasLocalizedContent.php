<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;

trait HasLocalizedContent
{
    public function translation(?string $locale = null): ?Model
    {
        $locale ??= app()->getLocale();
        $translations = $this->relationLoaded('translations')
            ? $this->translations
            : $this->translations()->get();

        return $translations->firstWhere('locale', $locale)
            ?? $translations->firstWhere('locale', config('shop.default_locale', 'en'))
            ?? $translations->first();
    }

    public function localized(string $attribute, ?string $locale = null): mixed
    {
        return $this->translation($locale)?->{$attribute};
    }
}

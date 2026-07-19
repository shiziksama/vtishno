<?php

namespace App\Support;

use App\Models\CollectionTranslation;
use App\Models\PageTranslation;
use App\Models\PostTranslation;
use App\Models\ProductTranslation;
use App\Models\TagTranslation;
use Illuminate\Support\Facades\Route;

class LocalizedUrls
{
    public static function current(string $targetLocale): string
    {
        $name = request()->route()?->getName();
        if (! $name || ! preg_match('/^(en|uk)\.(.+)$/', $name, $matches)) {
            return route($targetLocale.'.home');
        }

        $targetName = $targetLocale.'.'.$matches[2];
        if (! Route::has($targetName)) {
            return route($targetLocale.'.home');
        }

        $parameters = request()->route()->parameters();
        if (isset($parameters['slug'])) {
            $translatedSlug = self::translatedSlug($matches[2], (string) $parameters['slug'], $targetLocale);
            if (! $translatedSlug) {
                return route($targetLocale.'.home');
            }
            $parameters['slug'] = $translatedSlug;
        }

        return route($targetName, $parameters);
    }

    private static function translatedSlug(string $route, string $slug, string $targetLocale): ?string
    {
        $translationClass = match ($route) {
            'products.show' => ProductTranslation::class,
            'collections.show' => CollectionTranslation::class,
            'tags.show' => TagTranslation::class,
            'blog.show' => PostTranslation::class,
            'pages.show' => PageTranslation::class,
            default => null,
        };

        if (! $translationClass) {
            return $slug;
        }

        $foreignKey = match ($translationClass) {
            ProductTranslation::class => 'product_id',
            CollectionTranslation::class => 'collection_id',
            TagTranslation::class => 'tag_id',
            PostTranslation::class => 'post_id',
            default => 'page_id',
        };

        $translation = $translationClass::query()
            ->where('locale', app()->getLocale())->where('slug', $slug)->first();

        return $translationClass::query()
            ->where($foreignKey, $translation?->{$foreignKey})
            ->where('locale', $targetLocale)
            ->value('slug');
    }
}

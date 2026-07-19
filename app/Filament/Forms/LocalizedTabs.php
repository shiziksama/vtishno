<?php

namespace App\Filament\Forms;

use Closure;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;

final class LocalizedTabs
{
    /**
     * @param  Closure(string): array  $schema
     */
    public static function make(Closure $schema): Tabs
    {
        $tabs = [];

        foreach (config('shop.locales') as $locale => $label) {
            $tabs[] = Tab::make($label)
                ->statePath("translations.{$locale}")
                ->schema($schema($locale))
                ->columns(2);
        }

        return Tabs::make('Translations')
            ->tabs($tabs)
            ->columnSpanFull();
    }
}

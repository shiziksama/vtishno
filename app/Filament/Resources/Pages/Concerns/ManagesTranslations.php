<?php

namespace App\Filament\Resources\Pages\Concerns;

use Illuminate\Database\Eloquent\Model;

trait ManagesTranslations
{
    /** @var array<string, array<string, mixed>> */
    protected array $pendingTranslations = [];

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['translations'] = $this->record->translations
            ->keyBy('locale')
            ->map(fn (Model $translation): array => $translation->getAttributes())
            ->all();

        return $data;
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->extractTranslations($data);
    }

    protected function afterCreate(): void
    {
        $this->saveTranslations();
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return $this->extractTranslations($data);
    }

    protected function afterSave(): void
    {
        $this->saveTranslations();
    }

    private function extractTranslations(array $data): array
    {
        $this->pendingTranslations = $data['translations'] ?? [];
        unset($data['translations']);

        return $data;
    }

    private function saveTranslations(): void
    {
        foreach ($this->pendingTranslations as $locale => $attributes) {
            if (! array_key_exists($locale, config('shop.locales'))) {
                continue;
            }

            unset(
                $attributes['id'],
                $attributes['locale'],
                $attributes['created_at'],
                $attributes['updated_at'],
            );

            $this->record->translations()->updateOrCreate(
                ['locale' => $locale],
                $attributes,
            );
        }
    }
}

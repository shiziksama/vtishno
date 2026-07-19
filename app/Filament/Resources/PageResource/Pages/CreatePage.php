<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Resources\PageResource;
use App\Filament\Resources\Pages\Concerns\ManagesTranslations;
use Filament\Resources\Pages\CreateRecord;

class CreatePage extends CreateRecord
{
    use ManagesTranslations;

    protected static string $resource = PageResource::class;
}

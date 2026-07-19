<?php

namespace App\Filament\Resources\CollectionResource\Pages;

use App\Filament\Resources\CollectionResource;
use App\Filament\Resources\Pages\Concerns\ManagesTranslations;
use Filament\Resources\Pages\CreateRecord;

class CreateCollection extends CreateRecord
{
    use ManagesTranslations;

    protected static string $resource = CollectionResource::class;
}

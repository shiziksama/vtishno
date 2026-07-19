<?php

namespace App\Filament\Resources\TagResource\Pages;

use App\Filament\Resources\Pages\Concerns\ManagesTranslations;
use App\Filament\Resources\TagResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTag extends CreateRecord
{
    use ManagesTranslations;

    protected static string $resource = TagResource::class;
}

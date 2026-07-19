<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\Pages\Concerns\ManagesTranslations;
use App\Filament\Resources\ProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    use ManagesTranslations;

    protected static string $resource = ProductResource::class;
}

<?php

namespace App\Support;

use Filament\Forms\Components\RichEditor\RichContentRenderer;

final class RichContent
{
    public static function render(?string $content): RichContentRenderer
    {
        return RichContentRenderer::make($content)
            ->fileAttachmentsDisk('public')
            ->fileAttachmentsVisibility('public');
    }
}

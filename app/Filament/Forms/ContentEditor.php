<?php

namespace App\Filament\Forms;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\RichEditor\RichEditorTool;
use Filament\Support\Icons\Heroicon;

final class ContentEditor
{
    public static function make(string $name, string $directory): RichEditor
    {
        return RichEditor::make($name)
            ->columnSpanFull()
            ->fileAttachments(true)
            ->fileAttachmentsDisk('public')
            ->fileAttachmentsDirectory($directory)
            ->fileAttachmentsVisibility('public')
            ->fileAttachmentsAcceptedFileTypes([
                'image/jpeg',
                'image/png',
                'image/webp',
                'image/gif',
            ])
            ->fileAttachmentsMaxSize(12 * 1024)
            ->tools([
                RichEditorTool::make('attachFiles')
                    ->label('Додати фото')
                    ->hiddenLabel(false)
                    ->action(arguments: '{ alt: $getEditor().getAttributes(\'image\')?.alt, id: $getEditor().getAttributes(\'image\')?.id, src: $getEditor().getAttributes(\'image\')?.src }')
                    ->activeKey('image')
                    ->icon(Heroicon::Photo),
                RichEditorTool::make('grid')
                    ->label('Галерея / колонки')
                    ->hiddenLabel(false)
                    ->action()
                    ->activeJsExpression('false')
                    ->icon(Heroicon::ViewColumns),
            ])
            ->toolbarButtons([
                ['attachFiles', 'grid'],
                ['bold', 'italic', 'underline', 'strike', 'link'],
                ['h2', 'h3'],
                ['alignStart', 'alignCenter', 'alignEnd'],
                ['blockquote', 'bulletList', 'orderedList'],
                ['table'],
                ['undo', 'redo'],
            ])
            ->helperText('Зображення можна вставляти прямо в текст. Для галереї додайте сітку на 2–5 колонок і вставте зображення в кожну колонку.');
    }
}

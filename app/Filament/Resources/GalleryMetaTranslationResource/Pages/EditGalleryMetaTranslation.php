<?php

namespace App\Filament\Resources\GalleryMetaTranslationResource\Pages;

use App\Filament\Resources\GalleryMetaTranslationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGalleryMetaTranslation extends EditRecord
{
    protected static string $resource = GalleryMetaTranslationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

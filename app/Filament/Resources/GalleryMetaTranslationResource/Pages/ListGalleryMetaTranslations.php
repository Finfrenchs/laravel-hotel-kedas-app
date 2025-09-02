<?php

namespace App\Filament\Resources\GalleryMetaTranslationResource\Pages;

use App\Filament\Resources\GalleryMetaTranslationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGalleryMetaTranslations extends ListRecords
{
    protected static string $resource = GalleryMetaTranslationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

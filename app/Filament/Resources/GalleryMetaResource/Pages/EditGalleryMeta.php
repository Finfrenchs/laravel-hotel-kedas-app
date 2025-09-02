<?php

namespace App\Filament\Resources\GalleryMetaResource\Pages;

use App\Filament\Resources\GalleryMetaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGalleryMeta extends EditRecord
{
    protected static string $resource = GalleryMetaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

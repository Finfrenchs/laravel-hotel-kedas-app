<?php

namespace App\Filament\Resources\GalleryMetaResource\Pages;

use App\Filament\Resources\GalleryMetaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGalleryMetas extends ListRecords
{
    protected static string $resource = GalleryMetaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

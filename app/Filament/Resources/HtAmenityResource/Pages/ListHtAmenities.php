<?php

namespace App\Filament\Resources\HtAmenityResource\Pages;

use App\Filament\Resources\HtAmenityResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHtAmenities extends ListRecords
{
    protected static string $resource = HtAmenityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

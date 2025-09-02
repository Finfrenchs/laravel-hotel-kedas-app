<?php

namespace App\Filament\Resources\HtAmenityResource\Pages;

use App\Filament\Resources\HtAmenityResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHtAmenity extends EditRecord
{
    protected static string $resource = HtAmenityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

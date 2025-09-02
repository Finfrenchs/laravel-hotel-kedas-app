<?php

namespace App\Filament\Resources\HtRoomResource\Pages;

use App\Filament\Resources\HtRoomResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHtRoom extends EditRecord
{
    protected static string $resource = HtRoomResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

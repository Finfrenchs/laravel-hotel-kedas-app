<?php

namespace App\Filament\Resources\HtBookingResource\Pages;

use App\Filament\Resources\HtBookingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHtBookings extends ListRecords
{
    protected static string $resource = HtBookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

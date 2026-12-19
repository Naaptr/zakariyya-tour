<?php

namespace App\Filament\Resources\KeuanganTrips\Pages;

use App\Filament\Resources\KeuanganTrips\KeuanganTripResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKeuanganTrips extends ListRecords
{
    protected static string $resource = KeuanganTripResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

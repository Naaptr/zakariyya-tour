<?php

namespace App\Filament\Resources\KeuanganTrips\Pages;

use App\Filament\Resources\KeuanganTrips\KeuanganTripResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKeuanganTrip extends EditRecord
{
    protected static string $resource = KeuanganTripResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

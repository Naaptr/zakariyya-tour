<?php

namespace App\Filament\Resources\KeuanganTrips;

use App\Filament\Resources\KeuanganTrips\Pages\CreateKeuanganTrip;
use App\Filament\Resources\KeuanganTrips\Pages\EditKeuanganTrip;
use App\Filament\Resources\KeuanganTrips\Pages\ListKeuanganTrips;
use App\Filament\Resources\KeuanganTrips\Schemas\KeuanganTripForm;
use App\Filament\Resources\KeuanganTrips\Tables\KeuanganTripsTable;
use App\Models\KeuanganTrip;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KeuanganTripResource extends Resource
{
    protected static ?string $model = KeuanganTrip::class;

    protected static ?string $navigationLabel = 'Keuangan Trip';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return KeuanganTripForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KeuanganTripsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKeuanganTrips::route('/'),
            'create' => CreateKeuanganTrip::route('/create'),
            'edit' => EditKeuanganTrip::route('/{record}/edit'),
        ];
    }
}

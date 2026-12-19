<?php

namespace App\Filament\Resources\Pembayarans\Schemas;

use App\Models\Reservasi;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;

class PembayaranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('reservasi_id')
                    ->label('Kode Reservasi')
                    ->relationship('reservasi', 'kode_reservasi')
                    ->searchable()
                    ->preload()
                    ->live()
                    ->required(),

                TextInput::make('jumlah_bayar')
                    ->label('Jumlah Bayar')
                    ->numeric()
                    ->minValue(1)
                    ->prefix('Rp')
                    ->helperText(function (Get $get, ?\App\Models\Pembayaran $record = null): string {
                        $reservasiId = $get('reservasi_id');

                        if (!$reservasiId) {
                            return 'Pilih kode reservasi terlebih dahulu.';
                        }

                        $reservasi = Reservasi::find($reservasiId);

                        if (!$reservasi) {
                            return 'Data reservasi tidak ditemukan.';
                        }

                        $query = $reservasi->pembayarans()
                            ->whereIn('status_pembayaran', ['DP', 'Lunas']);

                        if ($record) {
                            $query->where('id', '!=', $record->id);
                        }

                        $totalDibayar = $query->sum('jumlah_bayar');

                        $sisaTagihan = max(
                            0,
                            (float) $reservasi->total_harga - (float) $totalDibayar
                        );

                        return 'Sisa tagihan: Rp ' .
                            number_format($sisaTagihan, 0, ',', '.');
                    })
                    ->required(),

                TextInput::make('metode_bayar')
                    ->label('Metode Pembayaran')
                    ->maxLength(50)
                    ->required(),

                DatePicker::make('tanggal_bayar')
                    ->label('Tanggal Pembayaran')
                    ->default(now())
                    ->required(),

                Textarea::make('catatan_admin')
                    ->label('Catatan Admin')
                    ->nullable()
                    ->columnSpanFull(),
            ]);
    }
}

<?php

namespace App\Filament\Resources\Reservasis\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;

class ReservasiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_reservasi')
                    ->label('Kode Reservasi')
                    ->required()
                    ->maxLength(30)
                    ->unique(ignoreRecord: true),

                Select::make('paket_wisata_id')
                    ->label('Paket Wisata')
                    ->relationship('paketWisata', 'nama_paket')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('nama_pemesan')
                    ->label('Nama Pemesan')
                    ->required()
                    ->maxLength(100),

                TextInput::make('no_hp')
                    ->label('Nomor HP / WhatsApp')
                    ->tel()
                    ->required()
                    ->maxLength(20),

                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->nullable()
                    ->maxLength(100),

                TextInput::make('jumlah_peserta')
                    ->label('Jumlah Peserta')
                    ->numeric()
                    ->integer()
                    ->minValue(1)
                    ->required(),

                TextInput::make('total_harga')
                    ->label('Total Harga')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                DateTimePicker::make('tanggal_reservasi')
                    ->label('Tanggal dan Waktu Reservasi')
                    ->required(),
            ]);
    }
}

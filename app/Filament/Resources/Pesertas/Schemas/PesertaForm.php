<?php

namespace App\Filament\Resources\Pesertas\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

class PesertaForm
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
                    ->required(),

                TextInput::make('nama_peserta')
                    ->label('Nama Peserta')
                    ->required()
                    ->maxLength(100),

                TextInput::make('nik_atau_identitas')
                    ->label('NIK atau Nomor Identitas')
                    ->required()
                    ->maxLength(30),

                TextInput::make('no_hp_peserta')
                    ->label('Nomor HP Peserta')
                    ->tel()
                    ->nullable()
                    ->maxLength(20),

                Select::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options([
                        'Laki-laki' => 'Laki-laki',
                        'Perempuan' => 'Perempuan',
                    ])
                    ->required(),
            ]);
    }
}

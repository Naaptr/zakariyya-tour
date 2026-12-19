<?php

namespace App\Filament\Resources\PaketWisatas\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;

class PaketWisataForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_paket')
                    ->label('Nama Paket')
                    ->required()
                    ->maxLength(150),

                TextInput::make('destinasi')
                    ->label('Destinasi')
                    ->required()
                    ->maxLength(150),

                Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->nullable()
                    ->columnSpanFull(),

                FileUpload::make('foto')
                    ->label('Foto Paket Wisata')
                    ->image()
                    ->disk('public')
                    ->directory('paket-wisata')
                    ->imageEditor()
                    ->maxSize(2048)
                    ->nullable()
                    ->columnSpanFull(),


                DatePicker::make('tanggal_berangkat')
                    ->label('Tanggal Berangkat')
                    ->required(),

                TextInput::make('harga')
                    ->label('Harga')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                TextInput::make('kuota_total')
                    ->label('Kuota Total')
                    ->numeric()
                    ->integer()
                    ->minValue(1)
                    ->required(),

                TextInput::make('kuota_tersedia')
                    ->label('Kuota Tersedia')
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->required(),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'tersedia' => 'Tersedia',
                        'penuh' => 'Penuh',
                        'selesai' => 'Selesai',
                    ])
                    ->default('tersedia')
                    ->required(),
            ]);
    }
}

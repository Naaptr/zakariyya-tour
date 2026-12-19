<?php

namespace App\Filament\Resources\Pembayarans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PembayaranInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pembayaran')
                    ->description('Informasi transaksi pembayaran pelanggan.')
                    ->schema([
                        TextEntry::make('reservasi.kode_reservasi')
                            ->label('Kode Reservasi'),

                        TextEntry::make('reservasi.nama_pemesan')
                            ->label('Nama Pemesan'),

                        TextEntry::make('user.name')
                            ->label('Admin')
                            ->placeholder('-'),

                        TextEntry::make('jumlah_bayar')
                            ->label('Jumlah Pembayaran')
                            ->formatStateUsing(
                                fn($state) => 'Rp ' .
                                    number_format((float) $state, 0, ',', '.')
                            ),

                        TextEntry::make('metode_bayar')
                            ->label('Metode Pembayaran'),

                        TextEntry::make('tanggal_bayar')
                            ->label('Tanggal Pembayaran')
                            ->date('d/m/Y'),

                        TextEntry::make('status_pembayaran')
                            ->label('Status Pembayaran')
                            ->badge()
                            ->color(fn($state) => match ($state) {
                                'DP' => 'warning',
                                'Lunas' => 'success',
                                default => 'gray',
                            }),

                        TextEntry::make('catatan_admin')
                            ->label('Catatan Admin')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}

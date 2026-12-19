<?php

namespace App\Filament\Resources\Reservasis\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use App\Models\Reservasi;

class ReservasiInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Reservasi')
                    ->description('Informasi pemesanan paket wisata oleh pelanggan.')
                    ->schema([
                        TextEntry::make('kode_reservasi')
                            ->label('Kode Reservasi'),

                        TextEntry::make('paketWisata.nama_paket')
                            ->label('Paket Wisata'),

                        TextEntry::make('nama_pemesan')
                            ->label('Nama Pemesan'),

                        TextEntry::make('no_hp')
                            ->label('Nomor HP / WhatsApp'),

                        TextEntry::make('email')
                            ->label('Email')
                            ->placeholder('-'),

                        TextEntry::make('jumlah_peserta')
                            ->label('Jumlah Peserta')
                            ->suffix(' orang'),

                        TextEntry::make('total_harga')
                            ->label('Total Harga')
                            ->formatStateUsing(
                                fn($state) => 'Rp ' . number_format((float) $state, 0, ',', '.')
                            ),

                        TextEntry::make('tanggal_reservasi')
                            ->label('Tanggal dan Waktu Reservasi')
                            ->dateTime('d/m/Y H:i'),
                    ])
                    ->columns(2),

                Section::make('Ringkasan Pembayaran')
                    ->description('Ringkasan pembayaran berdasarkan riwayat transaksi reservasi.')
                    ->schema([
                        TextEntry::make('total_tagihan')
                            ->label('Total Tagihan')
                            ->state(fn(Reservasi $record) => $record->total_harga)
                            ->formatStateUsing(
                                fn($state) => 'Rp ' . number_format((float) $state, 0, ',', '.')
                            ),

                        TextEntry::make('total_dibayar')
                            ->label('Total Dibayar')
                            ->state(fn(Reservasi $record) => $record->pembayarans()
                                ->whereIn('status_pembayaran', ['DP', 'Lunas'])
                                ->sum('jumlah_bayar'))
                            ->formatStateUsing(
                                fn($state) => 'Rp ' . number_format((float) $state, 0, ',', '.')
                            ),

                        TextEntry::make('sisa_tagihan')
                            ->label('Sisa Tagihan')
                            ->state(function (Reservasi $record) {
                                $totalDibayar = $record->pembayarans()
                                    ->whereIn('status_pembayaran', ['DP', 'Lunas'])
                                    ->sum('jumlah_bayar');

                                return max(0, (float) $record->total_harga - (float) $totalDibayar);
                            })
                            ->formatStateUsing(
                                fn($state) => 'Rp ' . number_format((float) $state, 0, ',', '.')
                            ),

                        TextEntry::make('status_ringkasan')
                            ->label('Status Pembayaran')
                            ->state(function (Reservasi $record) {
                                $totalDibayar = $record->pembayarans()
                                    ->whereIn('status_pembayaran', ['DP', 'Lunas'])
                                    ->sum('jumlah_bayar');

                                return $totalDibayar >= $record->total_harga
                                    ? 'Lunas'
                                    : 'Belum Lunas';
                            })
                            ->badge()
                            ->color(fn($state) => $state === 'Lunas' ? 'success' : 'warning'),
                    ])
                    ->columns(2),


                Section::make('Riwayat Pembayaran')
                    ->description('Daftar seluruh transaksi pembayaran untuk reservasi ini.')
                    ->schema([
                        RepeatableEntry::make('pembayarans')
                            ->label('Daftar Transaksi')
                            ->schema([
                                TextEntry::make('jumlah_bayar')
                                    ->label('Jumlah Pembayaran')
                                    ->formatStateUsing(
                                        fn($state) => 'Rp ' . number_format((float) $state, 0, ',', '.')
                                    ),

                                TextEntry::make('metode_bayar')
                                    ->label('Metode Pembayaran'),

                                TextEntry::make('tanggal_bayar')
                                    ->label('Tanggal Pembayaran')
                                    ->date('d/m/Y'),

                                TextEntry::make('status_pembayaran')
                                    ->label('Status Transaksi')
                                    ->badge()
                                    ->color(fn($state) => match ($state) {
                                        'DP' => 'warning',
                                        'Lunas' => 'success',
                                        default => 'gray',
                                    }),

                                TextEntry::make('catatan_admin')
                                    ->label('Catatan Admin')
                                    ->placeholder('-'),

                                TextEntry::make('user.name')
                                    ->label('Admin')
                                    ->placeholder('-'),
                            ])
                            ->columns(2),
                    ]),

            ]);
    }
}

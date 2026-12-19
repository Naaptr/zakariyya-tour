<?php

namespace App\Filament\Resources\Pembayarans\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PembayaransTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn(Builder $query) => $query
                    ->join('reservasis', 'pembayaran.reservasi_id', '=', 'reservasis.id')
                    ->orderBy('reservasis.kode_reservasi', 'asc')
                    ->orderBy('pembayaran.tanggal_bayar', 'asc')
                    ->orderBy('pembayaran.id', 'asc')
                    ->select('pembayaran.*')
            )
            ->columns([
                TextColumn::make('reservasi.kode_reservasi')
                    ->label('Kode Reservasi')
                    ->searchable(),

                TextColumn::make('user.name')
                    ->label('Admin')
                    ->placeholder('-')
                    ->searchable(),

                TextColumn::make('jumlah_bayar')
                    ->label('Jumlah Bayar')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format((float) $state, 0, ',', '.'))
                    ->sortable(),

                TextColumn::make('metode_bayar')
                    ->label('Metode Pembayaran')
                    ->searchable(),

                TextColumn::make('tanggal_bayar')
                    ->label('Tanggal Pembayaran')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('status_pembayaran')
                    ->label('Status Pembayaran')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Belum Lunas' => 'danger',
                        'DP' => 'warning',
                        'Lunas' => 'success',
                        default => 'gray',
                    }),

                TextColumn::make('catatan_admin')
                    ->label('Catatan Admin')
                    ->placeholder('-')
                    ->limit(30),
            ])
            ->filters([
                SelectFilter::make('status_pembayaran')
                    ->label('Status Pembayaran')
                    ->options([
                        'Belum Lunas' => 'Belum Lunas',
                        'DP' => 'DP',
                        'Lunas' => 'Lunas',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ]);
    }
}

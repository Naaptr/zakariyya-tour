<?php

namespace App\Filament\Resources\Pesertas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PesertasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn(Builder $query) => $query
                    ->join('reservasis', 'pesertas.reservasi_id', '=', 'reservasis.id')
                    ->orderBy('reservasis.kode_reservasi', 'asc')
                    ->orderBy('pesertas.nama_peserta', 'asc')
                    ->orderBy('pesertas.id', 'asc')
                    ->select('pesertas.*')
            )
            ->columns([
                TextColumn::make('nama_peserta')
                    ->label('Nama Peserta')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('reservasi.kode_reservasi')
                    ->label('Kode Reservasi')
                    ->searchable(),

                TextColumn::make('nik_atau_identitas')
                    ->label('NIK / Identitas')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('no_hp_peserta')
                    ->label('Nomor HP')
                    ->placeholder('-'),

                TextColumn::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Laki-laki' => 'info',
                        'Perempuan' => 'success',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options([
                        'Laki-laki' => 'Laki-laki',
                        'Perempuan' => 'Perempuan',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->requiresConfirmation(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

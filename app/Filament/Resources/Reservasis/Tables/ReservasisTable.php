<?php

namespace App\Filament\Resources\Reservasis\Tables;

use App\Models\Reservasi;
use App\Models\PaketWisata;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;

class ReservasisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_reservasi')
                    ->label('Kode Reservasi')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('nama_pemesan')
                    ->label('Nama Pemesan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('paketWisata.nama_paket')
                    ->label('Paket Wisata')
                    ->searchable(),

                TextColumn::make('no_hp')
                    ->label('Nomor HP')
                    ->searchable(),

                TextColumn::make('jumlah_peserta')
                    ->label('Jumlah Peserta')
                    ->sortable(),

                TextColumn::make('total_harga')
                    ->label('Total Harga')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format((float) $state, 0, ',', '.'))
                    ->sortable(),

                TextColumn::make('tanggal_reservasi')
                    ->label('Tanggal Reservasi')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('paket_wisata_id')
                    ->label('Paket Wisata')
                    ->relationship('paketWisata', 'nama_paket'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),

                DeleteAction::make()
                    ->requiresConfirmation()
                    ->action(function (Reservasi $record): void {
                        $berhasilDihapus = DB::transaction(function () use ($record) {
                            $reservasi = Reservasi::query()
                                ->lockForUpdate()
                                ->findOrFail($record->getKey());

                            // Periksa apakah reservasi memiliki riwayat pembayaran
                            if ($reservasi->pembayarans()->exists()) {
                                return false;
                            }

                            // Ambil paket wisata terkait
                            $paket = PaketWisata::query()
                                ->lockForUpdate()
                                ->findOrFail($reservasi->paket_wisata_id);

                            // Kembalikan kuota
                            $kuotaBaru = $paket->kuota_tersedia
                                + $reservasi->jumlah_peserta;

                            if ($kuotaBaru > $paket->kuota_total) {
                                return false;
                            }

                            $paket->kuota_tersedia = $kuotaBaru;

                            if ($paket->status !== 'selesai') {
                                $paket->status = 'tersedia';
                            }

                            $paket->save();

                            // Hapus reservasi
                            $reservasi->delete();

                            return true;
                        });

                        if (!$berhasilDihapus) {
                            Notification::make()
                                ->title('Reservasi Tidak Dapat Dihapus')
                                ->body('Reservasi memiliki riwayat pembayaran atau pengembalian kuota tidak valid.')
                                ->danger()
                                ->send();

                            return;
                        }

                        Notification::make()
                            ->title('Reservasi Berhasil Dihapus')
                            ->body('Data reservasi berhasil dihapus dan kuota paket telah dikembalikan.')
                            ->success()
                            ->send();
                    }),
            ]);
    }
}

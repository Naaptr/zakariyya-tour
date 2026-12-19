<?php

namespace App\Filament\Resources\Reservasis\Pages;

use App\Filament\Resources\Reservasis\ReservasiResource;
use App\Models\PaketWisata;
use App\Models\Reservasi;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EditReservasi extends EditRecord
{
    protected static string $resource = ReservasiResource::class;

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data) {
            $reservasi = Reservasi::query()
                ->lockForUpdate()
                ->findOrFail($record->getKey());

            $paketLamaId = $reservasi->paket_wisata_id;
            $paketBaruId = $data['paket_wisata_id'];
            $jumlahPesertaLama = (int) $reservasi->jumlah_peserta;
            $jumlahPesertaBaru = (int) $data['jumlah_peserta'];

            if ($paketLamaId == $paketBaruId) {
                $paket = PaketWisata::query()
                    ->lockForUpdate()
                    ->findOrFail($paketLamaId);

                $selisihPeserta = $jumlahPesertaBaru - $jumlahPesertaLama;

                $kuotaTersedia = $paket->kuota_tersedia - $selisihPeserta;

                if ($kuotaTersedia < 0) {
                    throw ValidationException::withMessages([
                        'data.jumlah_peserta' => 'Kuota paket wisata tidak mencukupi.',
                    ]);
                }

                if ($kuotaTersedia > $paket->kuota_total) {
                    throw ValidationException::withMessages([
                        'data.jumlah_peserta' => 'Kuota tersedia melebihi kuota total.',
                    ]);
                }

                $paket->kuota_tersedia = $kuotaTersedia;

                if ($paket->status !== 'selesai') {
                    $paket->status = $kuotaTersedia === 0 ? 'penuh' : 'tersedia';
                }

                $paket->save();
            } else {
                $paketLama = PaketWisata::query()
                    ->lockForUpdate()
                    ->findOrFail($paketLamaId);

                $paketBaru = PaketWisata::query()
                    ->lockForUpdate()
                    ->findOrFail($paketBaruId);

                $kuotaLama = $paketLama->kuota_tersedia + $jumlahPesertaLama;

                if ($kuotaLama > $paketLama->kuota_total) {
                    throw ValidationException::withMessages([
                        'data.paket_wisata_id' => 'Pengembalian kuota paket lama melebihi kuota total.',
                    ]);
                }

                if ($paketBaru->kuota_tersedia < $jumlahPesertaBaru) {
                    throw ValidationException::withMessages([
                        'data.jumlah_peserta' => 'Kuota paket wisata baru tidak mencukupi.',
                    ]);
                }

                $paketLama->kuota_tersedia = $kuotaLama;

                if ($paketLama->status !== 'selesai') {
                    $paketLama->status = 'tersedia';
                }

                $paketBaru->kuota_tersedia -= $jumlahPesertaBaru;

                if ($paketBaru->status !== 'selesai') {
                    $paketBaru->status = $paketBaru->kuota_tersedia === 0
                        ? 'penuh'
                        : 'tersedia';
                }

                $paketLama->save();
                $paketBaru->save();
            }

            $reservasi->update($data);

            return $reservasi;
        });
    }

    protected function handleRecordDeletion(Model $record): void
    {
        DB::transaction(function () use ($record) {
            $reservasi = Reservasi::query()
                ->lockForUpdate()
                ->findOrFail($record->getKey());

            $paket = PaketWisata::query()
                ->lockForUpdate()
                ->findOrFail($reservasi->paket_wisata_id);

            $kuotaBaru = $paket->kuota_tersedia + $reservasi->jumlah_peserta;

            if ($kuotaBaru > $paket->kuota_total) {
                throw ValidationException::withMessages([
                    'data.jumlah_peserta' => 'Pengembalian kuota melebihi kuota total.',
                ]);
            }

            $paket->kuota_tersedia = $kuotaBaru;

            if ($paket->status !== 'selesai') {
                $paket->status = 'tersedia';
            }

            $paket->save();

            $reservasi->delete();
        });
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

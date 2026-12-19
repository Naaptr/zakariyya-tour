<?php

namespace App\Filament\Resources\Reservasis\Pages;

use App\Filament\Resources\Reservasis\ReservasiResource;
use App\Models\PaketWisata;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateReservasi extends CreateRecord
{
    protected static string $resource = ReservasiResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            $paket = PaketWisata::query()
                ->lockForUpdate()
                ->findOrFail($data['paket_wisata_id']);

            $jumlahPeserta = (int) $data['jumlah_peserta'];

            if ($paket->kuota_tersedia < $jumlahPeserta) {
                throw ValidationException::withMessages([
                    'data.jumlah_peserta' => 'Kuota paket wisata tidak mencukupi.',
                ]);
            }

            $paket->kuota_tersedia -= $jumlahPeserta;

            if ($paket->kuota_tersedia == 0 && $paket->status !== 'selesai') {
                $paket->status = 'penuh';
            } elseif ($paket->status === 'penuh') {
                $paket->status = 'tersedia';
            }

            $paket->save();

            return static::getModel()::create($data);
        });
    }
}

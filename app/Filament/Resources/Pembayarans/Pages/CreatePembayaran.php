<?php

namespace App\Filament\Resources\Pembayarans\Pages;

use App\Filament\Resources\Pembayarans\PembayaranResource;
use App\Models\Reservasi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Filament\Resources\Pages\CreateRecord;

class CreatePembayaran extends CreateRecord
{
    protected static string $resource = PembayaranResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data): Model {

            $reservasi = Reservasi::query()
                ->lockForUpdate()
                ->findOrFail($data['reservasi_id']);

            $totalDibayar = $reservasi->pembayarans()
                ->whereIn('status_pembayaran', ['DP', 'Lunas'])
                ->sum('jumlah_bayar');

            $sisaTagihan = max(
                0,
                (float) $reservasi->total_harga - (float) $totalDibayar
            );

            $jumlahBayar = (float) $data['jumlah_bayar'];

            if ($sisaTagihan <= 0) {
                throw ValidationException::withMessages([
                    'data.jumlah_bayar' => 'Reservasi ini sudah lunas.',
                ]);
            }

            if ($jumlahBayar <= 0 || $jumlahBayar > $sisaTagihan) {
                throw ValidationException::withMessages([
                    'data.jumlah_bayar' => 'Pembayaran melebihi sisa tagihan Rp ' .
                        number_format($sisaTagihan, 0, ',', '.') . '.',
                ]);
            }

            // Status ditentukan otomatis berdasarkan sisa tagihan.
            $data['status_pembayaran'] = $jumlahBayar >= $sisaTagihan
                ? 'Lunas'
                : 'DP';

            // Admin diambil dari akun yang sedang login.
            $data['user_id'] = Auth::id();

            return $reservasi->pembayarans()->create($data);
        });
    }
}

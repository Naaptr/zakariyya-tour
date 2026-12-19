<?php

namespace App\Filament\Resources\Pembayarans\Pages;

use App\Filament\Resources\Pembayarans\PembayaranResource;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EditPembayaran extends EditRecord
{
    protected static string $resource = PembayaranResource::class;

    protected function handleRecordDeletion(Model $record): void
    {
        DB::transaction(function () use ($record): void {

            $pembayaran = Pembayaran::query()
                ->findOrFail($record->getKey());

            $reservasi = Reservasi::query()
                ->lockForUpdate()
                ->findOrFail($pembayaran->reservasi_id);

            // Kunci seluruh transaksi pembayaran reservasi.
            $pembayarans = $reservasi->pembayarans()
                ->orderBy('tanggal_bayar')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            // Hapus transaksi yang dipilih.
            $pembayaran->delete();

            // Hitung ulang status transaksi yang tersisa.
            $totalKumulatif = 0;
            $totalTagihan = (float) $reservasi->total_harga;
            $sudahLunas = false;

            foreach ($pembayarans->where('id', '!=', $pembayaran->id) as $transaksi) {

                $totalKumulatif += (float) $transaksi->jumlah_bayar;

                $statusBaru = 'DP';

                if (!$sudahLunas && $totalKumulatif >= $totalTagihan) {
                    $statusBaru = 'Lunas';
                    $sudahLunas = true;
                }

                if ($transaksi->status_pembayaran !== $statusBaru) {
                    $transaksi->update([
                        'status_pembayaran' => $statusBaru,
                    ]);
                }
            }
        });
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Hapus Pembayaran')
                ->modalDescription(
                    'Transaksi akan dihapus dan status pembayaran lainnya akan dihitung ulang.'
                )
                ->modalSubmitActionLabel('Ya, Hapus'),
        ];
    }
}

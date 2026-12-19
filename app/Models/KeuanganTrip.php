<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KeuanganTrip extends Model
{
    protected $table = 'keuangan_trip';

    protected $fillable = [
        'paket_wisata_id',
        'user_id',
        'jenis_transaksi',
        'keterangan',
        'nominal',
        'tanggal_transaksi',
    ];

    protected $casts = [
        'nominal' => 'integer',
        'tanggal_transaksi' => 'date',
    ];

    public function paketWisata(): BelongsTo
    {
        return $this->belongsTo(PaketWisata::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

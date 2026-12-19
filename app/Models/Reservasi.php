<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reservasi extends Model
{
    protected $fillable = [
        'kode_reservasi',
        'paket_wisata_id',
        'nama_pemesan',
        'no_hp',
        'email',
        'jumlah_peserta',
        'total_harga',
        'tanggal_reservasi',
    ];

    protected $casts = [
        'jumlah_peserta' => 'integer',
        'total_harga' => 'decimal:2',
        'tanggal_reservasi' => 'datetime',
    ];

    public function paketWisata(): BelongsTo
    {
        return $this->belongsTo(PaketWisata::class);
    }

    public function pesertas(): HasMany
    {
        return $this->hasMany(Peserta::class);
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }
}

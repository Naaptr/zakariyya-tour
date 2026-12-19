<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaketWisata extends Model
{
    protected $table = 'paket_wisata';

    protected $fillable = [
        'nama_paket',
        'destinasi',
        'deskripsi',
        'tanggal_berangkat',
        'harga',
        'kuota_total',
        'kuota_tersedia',
        'foto',
        'status',
    ];

    protected $casts = [
        'tanggal_berangkat' => 'date',
        'harga' => 'decimal:2',
        'kuota_total' => 'integer',
        'kuota_tersedia' => 'integer',
    ];

    public function reservasis(): HasMany
    {
        return $this->hasMany(Reservasi::class);
    }

    public function keuanganTrips(): HasMany
    {
        return $this->hasMany(KeuanganTrip::class);
    }
}

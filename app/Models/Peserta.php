<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peserta extends Model
{
    protected $fillable = [
        'reservasi_id',
        'nama_peserta',
        'nik_atau_identitas',
        'no_hp_peserta',
        'jenis_kelamin',
    ];

    protected $casts = [
        'jenis_kelamin' => 'string',
    ];

    public function reservasi(): BelongsTo
    {
        return $this->belongsTo(Reservasi::class);
    }
}

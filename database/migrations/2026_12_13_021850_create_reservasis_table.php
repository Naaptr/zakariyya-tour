<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservasis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_reservasi', 30)->unique();

            $table->foreignId('paket_wisata_id')
                ->constrained('paket_wisata')
                ->restrictOnDelete();

            $table->string('nama_pemesan', 100);
            $table->string('no_hp', 20);
            $table->string('email', 100)->nullable();
            $table->integer('jumlah_peserta');
            $table->decimal('total_harga', 12, 2);
            $table->dateTime('tanggal_reservasi');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};

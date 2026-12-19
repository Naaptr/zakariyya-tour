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
        Schema::create('keuangan_trip', function (Blueprint $table) {
            $table->id();

            $table->foreignId('paket_wisata_id')
                ->constrained('paket_wisata')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('jenis_transaksi', 20);
            $table->string('keterangan', 255);
            $table->integer('nominal');
            $table->date('tanggal_transaksi');

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keuangan_trip');
    }
};

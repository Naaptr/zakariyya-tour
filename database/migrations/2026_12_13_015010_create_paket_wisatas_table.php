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
        Schema::create('paket_wisata', function (Blueprint $table) {
            $table->id();
            $table->string('nama_paket', 150);
            $table->string('destinasi', 150);
            $table->text('deskripsi')->nullable();
            $table->date('tanggal_berangkat');
            $table->decimal('harga', 12, 2);
            $table->integer('kuota_total');
            $table->integer('kuota_tersedia');
            $table->enum('status', [
                'tersedia',
                'penuh',
                'selesai'
            ])->default('tersedia');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paket_wisatas');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tempat_kuliner', function (Blueprint $table) {
            $table->id('id_tempat');                    // ID Tempat
            $table->string('gambar')->nullable();       // Gambar
            $table->string('nama_tempat', 100);         // Nama Tempat
            $table->string('alamat');                   // Alamat
            $table->string('jenis_makanan', 60);        // Jenis Makanan
            $table->string('jam_operasional', 60);      // Jam Operasional
            $table->text('deskripsi')->nullable();      // kolom pendukung (opsional)
            $table->timestamps();

            $table->index('jenis_makanan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tempat_kuliner');
    }
};

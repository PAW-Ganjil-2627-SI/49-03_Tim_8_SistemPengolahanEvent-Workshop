<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration: membuat tabel master `kategori_tikets` (tipe tiket, harga, kuota, dan fasilitas benefit)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_tikets', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori');
            $table->integer('harga');
            $table->integer('kuota');
            $table->text('benefit');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori_tikets');
    }
};

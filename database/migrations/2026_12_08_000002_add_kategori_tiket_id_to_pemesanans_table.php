<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration: menambah foreign key `kategori_tiket_id` di tabel `pemesanans` agar berelasi ke `kategori_tikets`
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemesanans', function (Blueprint $table) {
            $table->foreignId('kategori_tiket_id')
                ->nullable()
                ->after('id')
                ->constrained('kategori_tikets')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pemesanans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kategori_tiket_id');
        });
    }
};

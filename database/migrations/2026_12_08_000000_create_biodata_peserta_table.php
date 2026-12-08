<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('biodata_peserta')) {
            Schema::create('biodata_peserta', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('ttl');
                $table->string('asal');
                $table->string('nomor', 30);
                $table->string('email');
                $table->string('gender', 30);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('biodata_peserta');
    }
};

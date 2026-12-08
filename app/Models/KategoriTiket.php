<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model KategoriTiket: mewakili tabel `kategori_tikets` di database.
 * Menyimpan tipe tiket (Early Bird, VIP, Regular), harga, kuota, dan benefit.
 */
class KategoriTiket extends Model
{
    // Daftar kolom yang boleh diisi langsung lewat create() atau update()
    protected $fillable = [
        'nama_kategori',
        'harga',
        'kuota',
        'benefit',
    ];

    // Relasi 1-ke-Banyak: 1 kategori tiket bisa dimiliki oleh banyak pemesanan
    public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class, 'kategori_tiket_id');
    }
}

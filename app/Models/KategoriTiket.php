<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriTiket extends Model
{

    protected $fillable = [
        'nama_kategori',
        'harga',
        'kuota',
        'benefit',
    ];

    public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class, 'kategori_tiket_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{

    protected $fillable = [
        'user_id',
        'kategori_tiket_id',
        'kategori_tiket',
        'jumlah_tiket',
        'total_harga',
        'metode_pembayaran',
        'nomor_va',
        'status_pembayaran',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kategoriTiket()
    {
        return $this->belongsTo(KategoriTiket::class, 'kategori_tiket_id');
    }
}

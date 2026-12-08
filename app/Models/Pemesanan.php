<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Pemesanan: mewakili tabel `pemesanans` (data transaksi pembelian tiket).
 */
class Pemesanan extends Model
{
    // Kolom yang boleh diisi secara massal lewat create() / update()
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

    // Relasi ke User: setiap pemesanan dimiliki oleh 1 user pembeli
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke KategoriTiket: setiap pemesanan merujuk ke 1 kategori tiket
    public function kategoriTiket()
    {
        return $this->belongsTo(KategoriTiket::class, 'kategori_tiket_id');
    }
}

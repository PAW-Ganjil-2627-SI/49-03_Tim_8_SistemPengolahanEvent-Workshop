<?php

namespace Database\Seeders;

use App\Models\KategoriTiket;
use Illuminate\Database\Seeder;

/**
 * Seeder KategoriTiketSeeder: mengisi data awal 3 tipe tiket (Early Bird, Regular, VIP) ke database.
 */
class KategoriTiketSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_kategori' => 'Early Bird',
                'harga' => 50000,
                'kuota' => 30,
                'benefit' => 'Akses Seminar, E-Sertifikat, Recording Materi',
            ],
            [
                'nama_kategori' => 'Regular',
                'harga' => 100000,
                'kuota' => 50,
                'benefit' => 'Akses Seminar, E-Sertifikat, Recording Materi',
            ],
            [
                'nama_kategori' => 'VIP',
                'harga' => 250000,
                'kuota' => 20,
                'benefit' => 'Kursi Baris Depan, Q&A Eksklusif, Lunch',
            ],
        ];

        foreach ($data as $item) {
            KategoriTiket::firstOrCreate(
                ['nama_kategori' => $item['nama_kategori']],
                $item
            );
        }
    }
}

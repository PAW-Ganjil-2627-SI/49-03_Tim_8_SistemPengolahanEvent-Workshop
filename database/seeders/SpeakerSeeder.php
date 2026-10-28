<?php

namespace Database\Seeders;

use App\Models\Speaker;
use Illuminate\Database\Seeder;

class SpeakerSeeder extends Seeder
{
    public function run(): void
    {
        $speakers = [
            [
                'nama' => 'Yehuda Wicaksono',
                'keahlian' => 'Teknologi Informasi',
                'institusi' => 'Telkom University',
                'riwayat' => 'Telkom University',
                'portofolio' => 'https://example.com',
                'foto' => 'images/YEH.jpeg',
            ],
            [
                'nama' => 'Fathir Gonz',
                'keahlian' => 'Digital Marketing',
                'institusi' => 'Universitas Indonesia',
                'riwayat' => 'Universitas Indonesia',
                'portofolio' => 'https://example.com',
                'foto' => 'images/patir.jpeg',
            ],
            [
                'nama' => 'Elfetzino',
                'keahlian' => 'Data Science',
                'institusi' => 'Institut Teknologi Bandung',
                'riwayat' => 'Institut Teknologi Bandung',
                'portofolio' => 'https://example.com',
                'foto' => 'images/yadi.jpeg',
            ],
        ];

        foreach ($speakers as $speaker) {
            Speaker::firstOrCreate(
                ['nama' => $speaker['nama']],
                $speaker
            );
        }
    }
}

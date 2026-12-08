<?php

namespace Database\Seeders;

<<<<<<< HEAD
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
=======
use Illuminate\Database\Seeder;
>>>>>>> origin/Modul_Tiket_dan_Kategori

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
<<<<<<< HEAD
        // Akun Admin (Bisa CRUD penuh)
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Najmi',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // Akun User Biasa (Hanya bisa melihat daftar & detail)
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Peserta Biasa',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );
=======
        $this->call([
            UserSeeder::class,
            KategoriTiketSeeder::class,
        ]);
>>>>>>> origin/Modul_Tiket_dan_Kategori
    }
}

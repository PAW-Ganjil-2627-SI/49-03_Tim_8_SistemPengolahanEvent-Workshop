<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $name = config('admin.name');
        $email = config('admin.email');
        $password = config('admin.password');

        if (! is_string($name) || trim($name) === ''
            || ! is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false
            || ! is_string($password) || $password === '') {
            throw new RuntimeException('Isi ADMIN_NAME, ADMIN_EMAIL, dan ADMIN_PASSWORD di .env sebelum menjalankan AdminSeeder.');
        }

        $admin = User::firstOrNew(['email' => $email]);
        $admin->name = $name;
        $admin->password = $password;
        $admin->is_admin = true;
        $admin->role = 'admin';
        $admin->save();
    }
}

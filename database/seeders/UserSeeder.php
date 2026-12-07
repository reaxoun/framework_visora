<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // AKUN ADMIN
        User::updateOrCreate(
            ['email' => 'admin@visora.com'],
            [
                'name' => 'Admin VISORA',
                'phone' => '081234567801',
                'password' => 'Admin12345',
                'role' => 'admin',
            ]
        );

        // AKUN USER
        User::updateOrCreate(
            ['email' => 'user@visora.com'],
            [
                'name' => 'User VISORA',
                'phone' => '081234567802',
                'password' => 'User12345',
                'role' => 'user',
            ]
        );

        // AKUN EKSEKUTOR
        User::updateOrCreate(
            ['email' => 'eksekutor@visora.com'],
            [
                'name' => 'Eksekutor VISORA',
                'phone' => '081234567803',
                'password' => 'Eksekutor12345',
                'role' => 'eksekutor',
            ]
        );
    }
}

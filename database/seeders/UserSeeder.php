<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin Dapur Razka
        User::create([
            'name'     => 'Nava Admin',
            'email'    => 'admin@dapurrazka.com',
            'password' => 'password',
            'role'     => 'admin',
            'no_hp'    => '087708771556',
        ]);

        // Akun pembeli Dapur Razka
        User::create([
            'name'     => 'Pelanggan Razka',
            'email'    => 'pembeli@dapurrazka.com',
            'password' => 'password',
            'role'     => 'user',
        ]);
    }
}

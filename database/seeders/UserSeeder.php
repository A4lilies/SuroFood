<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Mitra Warung Suroboyo',
                'email' => 'mitra@surofood.test',
                'password' => Hash::make('password'),
                'role' => 'mitra',
                'district' => 'Gubeng',
                'whatsapp' => '081234567801',
                'address' => 'Jl. Sulawesi No. 12, Gubeng, Surabaya',
            ],
            [
                'name' => 'Budi Warga Umum',
                'email' => 'umum@surofood.test',
                'password' => Hash::make('password'),
                'role' => 'umum',
                'district' => 'Wonokromo',
                'whatsapp' => '081234567802',
                'address' => 'Jl. Joyoboyo No. 8, Wonokromo, Surabaya',
            ],
            [
                'name' => 'Komunitas Berbagi Surabaya',
                'email' => 'komunitas@surofood.test',
                'password' => Hash::make('password'),
                'role' => 'komunitas',
                'district' => 'Rungkut',
                'whatsapp' => '081234567803',
                'address' => 'Jl. Rungkut Madya No. 25, Surabaya',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['email' => $user['email']], $user);
        }
    }
}

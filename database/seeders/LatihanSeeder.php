<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LatihanSeeder extends Seeder
{
    public function run(): void
    {
        $alya = User::firstOrCreate(
            ['email' => 'alya@example.test'],
            [
                'name' => 'Alya',
                'password' => Hash::make('Latihan-123!'),
            ]
        );

        $bima = User::firstOrCreate(
            ['email' => 'bima@example.test'],
            [
                'name' => 'Bima',
                'password' => Hash::make('Latihan-123!'),
            ]
        );

        // Lanjutkan kode seeding tiket / relasi memakai $alya dan $bima di bawah ini
    }
}
